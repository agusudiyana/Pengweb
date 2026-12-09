<?php

namespace App\Models;

use App\Models\Concerns\UsesPdoCrud;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use PDO;

/**
 * Eloquent and PDO-enabled model for the tb_jas table.
 *
 * @property int $id_jas
 * @property string $Nama_jas
 * @property string $foto
 * @property string $kategori
 * @property string $Ukuran_jas
 * @property string $Warna_jas
 * @property float $Harga_sewa
 * @property int $Stok
 */
class Jas extends Model
{
    use UsesPdoCrud;

    protected $table = 'tb_jas';

    protected $primaryKey = 'id_jas';

    public $timestamps = false;

    protected $fillable = [
        'Nama_jas',
        'foto',
        'kategori',
        'Ukuran_jas',
        'Warna_jas',
        'Harga_sewa',
        'Stok',
    ];

    /**
     * @return list<string>
     */
    protected static function searchableColumns(): array
    {
        return ['Nama_jas', 'kategori', 'Warna_jas', 'Ukuran_jas'];
    }

    public static function deleteAndDetachOrders(int $jasId): void
    {
        static::runInPdoTransaction(static function (PDO $pdo) use ($jasId): void {
            if (Schema::hasTable('tb_order')) {
                $pdo->prepare('UPDATE `tb_order` SET `id_jas` = NULL WHERE `id_jas` = ?')
                    ->execute([$jasId]);
            }

            static::deletePdo($jasId);
        });
    }
}
