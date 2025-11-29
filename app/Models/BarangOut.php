<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangOut extends Model
{
    protected $table = 'barang_out';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'qty',
    ];
}
