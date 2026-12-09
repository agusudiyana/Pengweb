<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent model for the tb_customer table.
 *
 * @property int $id_customer
 * @property string $nama_customer
 * @property string $no_hp
 * @property string|null $KTP
 */
class Customer extends Model
{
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
}
