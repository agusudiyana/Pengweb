<?php

namespace App\Models;

use App\Models\Concerns\UsesPdoCrud;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use PDO;

/**
 * Model Eloquent sekaligus PDO untuk tabel tb_customer.
 *
 * @property int $id_customer
 * @property string $nama_customer
 * @property string $no_hp
 * @property string|null $KTP
 */
class Customer extends Model
{
    use UsesPdoCrud;

    /** @var string */
    protected $table = 'tb_customer';

    /** @var string */
    protected $primaryKey = 'id_customer';

    /** @var bool */
    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'nama_customer',
        'no_hp',
        'KTP',
    ];

    /**
     * Daftar kolom yang dicari oleh paginatePdo().
     *
     * @return list<string>
     */
    protected static function searchableColumns(): array
    {
        return ['nama_customer', 'no_hp', 'KTP'];
    }

    /**
     * Ambil daftar order milik customer tertentu menggunakan PDO.
     *
     * @return list<object>
     */
    public static function ordersFor(int $customerId): array
    {
        if (! Schema::hasTable('tb_order')) {
            return [];
        }

        $stmt = static::pdo()->prepare(
            'SELECT id_order, tanggal_sewa, tanggal_kembali, status, total_harga FROM tb_order WHERE id_customer = ? ORDER BY id_order DESC'
        );
        $stmt->execute([$customerId]);

        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        return array_values(array_filter($rows, is_object(...)));
    }

    /**
     * Hapus customer beserta data order dan pengembalian terkait dalam transaksi PDO.
     */
    public static function deleteWithOrders(int $customerId): void
    {
        static::runInPdoTransaction(static function (PDO $pdo) use ($customerId): void {
            if (Schema::hasTable('tb_order')) {
                $orderStmt = $pdo->prepare('SELECT id_order FROM tb_order WHERE id_customer = ?');
                $orderStmt->execute([$customerId]);

                $orderIds = array_values(array_map(
                    static fn (mixed $id): int => is_numeric($id) ? (int) $id : 0,
                    $orderStmt->fetchAll(PDO::FETCH_COLUMN)
                ));

                if ($orderIds !== []) {
                    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));

                    if (Schema::hasTable('tb_pengembalian')) {
                        $pdo->prepare("DELETE FROM tb_pengembalian WHERE id_order IN ({$placeholders})")
                            ->execute($orderIds);
                    }

                    if (Schema::hasTable('tb_detail_transaksi')) {
                        $pdo->prepare("DELETE FROM tb_detail_transaksi WHERE id_order IN ({$placeholders})")
                            ->execute($orderIds);
                    }

                    $pdo->prepare('DELETE FROM tb_order WHERE id_customer = ?')
                        ->execute([$customerId]);
                }
            }

            static::deletePdo($customerId);
        });
    }
}
