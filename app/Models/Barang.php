<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'id_kategori',
        'nama_barang',
        'jenis_barang',
        'harga_sewa',
        'stok',
        'deskripsi',
        'foto',
    ];

    protected $casts = [
        'harga_sewa' => 'decimal:2',
        'stok' => 'integer',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function detailBarang(): HasMany
    {
        return $this->hasMany(
            DetailBarang::class,
            'id_barang',
            'id_barang'
        );
    }

    public function detailPenyewaan(): HasMany
    {
        return $this->hasMany(
            DetailPenyewaan::class,
            'id_barang',
            'id_barang'
        );
    }
}