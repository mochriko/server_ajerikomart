<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangIn extends Model
{
    protected $table = 'barang_in';
    
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'qty',
    ];
}
