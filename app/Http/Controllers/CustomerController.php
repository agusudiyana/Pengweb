<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    private const PER_PAGE = 10;

    /**
     * Tampilkan halaman utama CRUD customer beserta daftar dan pagination.
     */
    public function index(Request $request): View
    {
        return $this->renderPage($request);
    }

    /**
     * Tampilkan halaman detail khusus untuk satu customer.
     */
    public function show(int $customer): View
    {
        $record = Customer::findPdo($customer);

        if ($record === null) {
            abort(404);
        }

        return view('customers.index', [
            'customers' => [],
            'editingCustomer' => null,
            'detailCustomer' => $record,
            'detailOrders' => Customer::ordersFor($customer),
            'search' => '',
            'currentPage' => 1,
            'totalPages' => 1,
            'totalCustomers' => 0,
        ]);
    }

    /**
     * Tampilkan halaman CRUD dengan form terisi data customer yang akan diedit.
     */
    public function edit(Request $request, int $customer): View
    {
        $record = Customer::findPdo($customer);

        if ($record === null) {
            abort(404);
        }

        return $this->renderPage($request, $record);
    }

    /**
     * Simpan data customer baru ke database melalui PDO.
     */
    public function store(Request $request): RedirectResponse
    {
        Customer::insertPdo($this->validatedCustomer($request));

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data customer berhasil ditambahkan.');
    }

    /**
     * Perbarui data customer yang sudah ada melalui PDO.
     */
    public function update(Request $request, int $customer): RedirectResponse
    {
        $existing = Customer::findPdo($customer);

        if ($existing === null) {
            abort(404);
        }

        $existingKtp = property_exists($existing, 'KTP') && is_string($existing->KTP) ? $existing->KTP : null;

        Customer::updatePdo($customer, $this->validatedCustomer($request, $existingKtp));

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    /**
     * Hapus data customer beserta order dan pengembalian terkait.
     */
    public function destroy(int $customer): RedirectResponse
    {
        if (Customer::findPdo($customer) === null) {
            abort(404);
        }

        Customer::deleteWithOrders($customer);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data customer beserta data order terkait berhasil dihapus.');
    }

    private function renderPage(Request $request, ?object $editingCustomer = null): View
    {
        $search = trim($request->string('q')->toString());
        $pagination = Customer::paginatePdo($search, $request->integer('page', 1), self::PER_PAGE);

        return view('customers.index', [
            'customers' => $pagination['items'],
            'editingCustomer' => $editingCustomer,
            'detailCustomer' => null,
            'detailOrders' => [],
            'search' => $search,
            'currentPage' => $pagination['currentPage'],
            'totalPages' => $pagination['totalPages'],
            'totalCustomers' => $pagination['total'],
        ]);
    }

    /**
     * Validasi input customer dan proses unggahan foto KTP jika ada.
     *
     * @return array{nama_customer: string, no_hp: string, KTP: string|null}
     */
    private function validatedCustomer(Request $request, ?string $existingKtp = null): array
    {
        /** @var array{nama_customer: string, no_hp: string, KTP?: string|null} $validated */
        $validated = $request->validate(
            [
                'nama_customer' => ['required', 'string', 'max:200', 'regex:/^[\pL\s]+$/u'],
                'no_hp' => ['required', 'string', 'max:30', 'regex:/^[0-9]+$/'],
                'KTP' => ['nullable', 'string', 'max:255', 'regex:/^[0-9]+$/'],
                'ktp_file' => [
                    'nullable',
                    'file',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'mimetypes:image/jpeg,image/png,image/webp',
                    'max:2048',
                ],
            ],
            [
                'nama_customer.required' => 'Nama customer wajib diisi.',
                'nama_customer.regex' => 'Nama customer hanya boleh berisi huruf dan spasi.',
                'no_hp.required' => 'No. HP wajib diisi.',
                'no_hp.regex' => 'No. HP hanya boleh berisi angka.',
                'KTP.regex' => 'Nomor KTP hanya boleh berisi angka.',
                'ktp_file.image' => 'File yang diunggah harus berupa gambar.',
                'ktp_file.mimes' => 'Foto KTP harus berformat JPG, JPEG, PNG, atau WEBP (tidak boleh PDF atau file lain).',
                'ktp_file.mimetypes' => 'Foto KTP harus berupa file gambar yang valid (JPG, JPEG, PNG, atau WEBP).',
                'ktp_file.max' => 'Ukuran foto KTP maksimal 2 MB.',
            ]
        );

        $ktp = $validated['KTP'] ?? $existingKtp;
        $uploadedFile = $request->file('ktp_file');

        if ($uploadedFile instanceof UploadedFile) {
            $uploadDir = public_path('uploads/identitas');

            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $extension = strtolower($uploadedFile->getClientOriginalExtension()) ?: 'png';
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
