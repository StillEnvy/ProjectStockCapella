<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';  // nama tabel

    protected $fillable = [
        'nama',
        'kategori',
        'stock',
    ];
    public function movements()
    {
        return $this->hasMany(StokBarang::class, 'item_id');
    }

    public function getTotalStockAttribute()
    {
        $in  = $this->movements()->where('type', 'IN')->sum('quantity');
        $out = $this->movements()->where('type', 'OUT')->sum('quantity');

        return $in - $out;
    }
}
