<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangIn extends Model
{
    protected $table = 'penerimaan';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'barang_id',
        'supplier',
        'penerima_id',
        'tgl_masuk',
        'qty',
    ];

    /**
     * Get the barang that was received.
     */
    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }

    /**
     * Get the staff member who received the item.
     */
    public function penerima()
    {
        return $this->belongsTo(Staff::class, 'penerima_id');
    }
}
