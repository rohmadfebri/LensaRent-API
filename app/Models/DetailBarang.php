<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DetailBarang extends Model
{
    protected $table = 'detail_barang';
    protected $primaryKey = 'id_detail_barang';

    protected $fillable = [
        'id_barang',
        'kode_unit',
        'kondisi',
        'status_unit',
        'keterangan',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(
            Barang::class,
            'id_barang',
            'id_barang'
        );
    }

    public function detailPenyewaan(): HasMany
    {
        return $this->hasMany(
            DetailPenyewaan::class,
            'id_detail_barang',
            'id_detail_barang'
        );
    }
}