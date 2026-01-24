<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangOut extends Model
{
    protected $table = 'pengiriman';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'barang_id',
        'tgl_keluar',
        'tujuan',
        'pengirim_id',
        'qty',
    ];

    /**
     * Get the barang that was shipped.
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    /**
     * Get the staff member who shipped the item.
     */
    public function pengirim()
    {
        return $this->belongsTo(Staff::class, 'pengirim_id');
    }
}
