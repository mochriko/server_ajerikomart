<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'qty',
    ];

    /**
     * Get all penerimaan (incoming items) for this barang.
     */
    public function penerimaan()
    {
        return $this->hasMany(BarangIn::class, 'barang_id');
    }

    /**
     * Get all pengiriman (outgoing items) for this barang.
     */
    public function pengiriman()
    {
        return $this->hasMany(BarangOut::class, 'barang_id');
    }
}
