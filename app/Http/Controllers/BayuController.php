<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use PDO;
use Throwable;

class BayuController extends Controller
{
    private const PER_PAGE = 10;

    public function index(Request $request): View
    {
        return $this->renderPage($request);
    }

    public function show(int $customer): View
    {
        $pdo = $this->pdo();
        $record = $this->findCustomer($pdo, $customer);

        if ($record === null) {
            abort(404);
        }

        return view('bayu', [
            'customers' => [],
            'editingCustomer' => null,
            'detailCustomer' => $record,
            'detailOrders' => $this->fetchCustomerOrders($pdo, $customer),
            'search' => '',
            'currentPage' => 1,
            'totalPages' => 1,
            'totalCustomers' => 0,
        ]);
    }

    public function edit(Request $request, int $customer): View
    {
        $record = $this->findCustomer($this->pdo(), $customer);

        if ($record === null) {
            abort(404);
        }

        return $this->renderPage($request, $record);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedCustomer($request);

        $stmt = $this->pdo()->prepare(
            'INSERT INTO tb_customer (nama_customer, no_hp, KTP) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $data['nama_customer'],
            $data['no_hp'],
            $data['KTP'],
        ]);

        return redirect()
            ->route('bayu')
            ->with('success', 'Data customer berhasil ditambahkan.');
    }

    public function update(Request $request, int $customer): RedirectResponse
    {
        $pdo = $this->pdo();
        $existing = $this->findCustomer($pdo, $customer);

        if ($existing === null) {
            abort(404);
        }

        $existingKtp = property_exists($existing, 'KTP') && is_string($existing->KTP) ? $existing->KTP : null;
        $data = $this->validatedCustomer($request, $existingKtp);

        $stmt = $pdo->prepare(
            'UPDATE tb_customer SET nama_customer = ?, no_hp = ?, KTP = ? WHERE id_customer = ?'
        );
        $stmt->execute([
            $data['nama_customer'],
            $data['no_hp'],
            $data['KTP'],
            $customer,
        ]);

        return redirect()
            ->route('bayu')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(int $customer): RedirectResponse
    {
        $pdo = $this->pdo();

        if ($this->findCustomer($pdo, $customer) === null) {
            abort(404);
        }

        $startedTransaction = false;

        if (! $pdo->inTransaction()) {
            $pdo->beginTransaction();
            $startedTransaction = true;
        }

        try {
            if (Schema::hasTable('tb_order')) {
                $orderStmt = $pdo->prepare('SELECT id_order FROM tb_order WHERE id_customer = ?');
                $orderStmt->execute([$customer]);

                $orderIds = array_values(array_map(
                    static fn (mixed $id): int => is_numeric($id) ? (int) $id : 0,
                    $orderStmt->fetchAll(PDO::FETCH_COLUMN)
                ));

                if ($orderIds !== []) {
                    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));

                    if (Schema::hasTable('tb_pengembalian')) {
                        $pengembalianStmt = $pdo->prepare(
                            "DELETE FROM tb_pengembalian WHERE id_order IN ({$placeholders})"
                        );
                        $pengembalianStmt->execute($orderIds);
                    }

                    if (Schema::hasTable('tb_detail_transaksi')) {
                        $detailStmt = $pdo->prepare(
                            "DELETE FROM tb_detail_transaksi WHERE id_order IN ({$placeholders})"
                        );
                        $detailStmt->execute($orderIds);
                    }

                    $deleteOrdersStmt = $pdo->prepare('DELETE FROM tb_order WHERE id_customer = ?');
                    $deleteOrdersStmt->execute([$customer]);
                }
            }

            $stmt = $pdo->prepare('DELETE FROM tb_customer WHERE id_customer = ?');
            $stmt->execute([$customer]);

            if ($startedTransaction) {
                $pdo->commit();
            }
        } catch (Throwable $e) {
            if ($startedTransaction) {
                $pdo->rollBack();
            }

            throw $e;
        }

        return redirect()
            ->route('bayu')
            ->with('success', 'Data customer beserta data order terkait berhasil dihapus.');
    }

    private function renderPage(Request $request, ?object $editingCustomer = null): View
    {
        $pdo = $this->pdo();
        $search = trim($request->string('q')->toString());
        $totalCustomers = $this->countCustomers($pdo, $search);
        $totalPages = max(1, (int) ceil($totalCustomers / self::PER_PAGE));
        $currentPage = min(max(1, $request->integer('page', 1)), $totalPages);
        $offset = ($currentPage - 1) * self::PER_PAGE;

        $customers = $this->fetchCustomers($pdo, $search, self::PER_PAGE, $offset);

        return view('bayu', [
            'customers' => $customers,
            'editingCustomer' => $editingCustomer,
            'detailCustomer' => null,
            'detailOrders' => [],
            'search' => $search,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalCustomers' => $totalCustomers,
        ]);
    }

    private function pdo(): PDO
    {
        return DB::connection()->getPdo();
    }

    private function countCustomers(PDO $pdo, string $search): int
    {
        if ($search !== '') {
            $like = "%{$search}%";
            $stmt = $pdo->prepare(
                'SELECT COUNT(*) FROM tb_customer WHERE nama_customer LIKE ? OR no_hp LIKE ? OR KTP LIKE ?'
            );
            $stmt->execute([$like, $like, $like]);
        } else {
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM tb_customer');
            $stmt->execute();
        }

        return (int) $stmt->fetchColumn();
    }

    /**
     * @return list<object>
     */
    private function fetchCustomers(PDO $pdo, string $search, int $limit, int $offset): array
    {
        if ($search !== '') {
            $like = "%{$search}%";
            $stmt = $pdo->prepare(
                'SELECT id_customer, nama_customer, no_hp, KTP FROM tb_customer WHERE nama_customer LIKE ? OR no_hp LIKE ? OR KTP LIKE ? ORDER BY id_customer DESC LIMIT ? OFFSET ?'
            );
            $stmt->bindValue(1, $like, PDO::PARAM_STR);
            $stmt->bindValue(2, $like, PDO::PARAM_STR);
            $stmt->bindValue(3, $like, PDO::PARAM_STR);
            $stmt->bindValue(4, $limit, PDO::PARAM_INT);
            $stmt->bindValue(5, $offset, PDO::PARAM_INT);
        } else {
            $stmt = $pdo->prepare(
                'SELECT id_customer, nama_customer, no_hp, KTP FROM tb_customer ORDER BY id_customer DESC LIMIT ? OFFSET ?'
            );
            $stmt->bindValue(1, $limit, PDO::PARAM_INT);
            $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        }

        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_values(array_filter($rows, is_object(...)));
    }

    private function findCustomer(PDO $pdo, int $id): ?object
    {
        $stmt = $pdo->prepare(
            'SELECT id_customer, nama_customer, no_hp, KTP FROM tb_customer WHERE id_customer = ? LIMIT 1'
        );
        $stmt->execute([$id]);

        $row = $stmt->fetch(PDO::FETCH_OBJ);

        return is_object($row) ? $row : null;
    }

    /**
     * @return list<object>
     */
    private function fetchCustomerOrders(PDO $pdo, int $customerId): array
    {
        if (! Schema::hasTable('tb_order')) {
            return [];
        }

        $stmt = $pdo->prepare(
            'SELECT id_order, tanggal_sewa, tanggal_kembali, status, total_harga FROM tb_order WHERE id_customer = ? ORDER BY id_order DESC'
        );
        $stmt->execute([$customerId]);

        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_values(array_filter($rows, is_object(...)));
    }

    /**
     * @return array{nama_customer: string, no_hp: string, KTP: string|null}
     */
    private function validatedCustomer(Request $request, ?string $existingKtp = null): array
    {
        /** @var array{nama_customer: string, no_hp: string, KTP?: string|null} $validated */
        $validated = $request->validate([
            'nama_customer' => ['required', 'string', 'max:200'],
            'no_hp' => ['required', 'string', 'max:30'],
            'KTP' => ['nullable', 'string', 'max:255'],
            'ktp_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $ktp = $validated['KTP'] ?? $existingKtp;
        $uploadedFile = $request->file('ktp_file');

        if ($uploadedFile instanceof UploadedFile) {
            $uploadDir = public_path('uploads/identitas');

            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $extension = $uploadedFile->getClientOriginalExtension() ?: 'png';
            $filename = 'id_'.time().'_'.Str::lower(Str::random(8)).'.'.$extension;
            $uploadedFile->move($uploadDir, $filename);

            $ktp = 'uploads/identitas/'.$filename;
        }

        return [
            'nama_customer' => $validated['nama_customer'],
            'no_hp' => $validated['no_hp'],
            'KTP' => $ktp,
        ];
    }
}
