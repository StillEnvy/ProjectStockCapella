<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokBarang extends Model
{
    protected $table = 'stok_barang';

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected $fillable = [
        'item_id',
        'type',
        'quantity',
    ];

    public $timestamps = false;

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'item_id', 'id');
    }
}
