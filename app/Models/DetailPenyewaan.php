<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPenyewaan extends Model
{
    protected $table = 'detail_penyewaan';
    protected $primaryKey = 'id_detail_sewa';

    protected $fillable = [
        'id_sewa',
        'id_barang',
        'id_detail_barang',
        'jumlah',
        'harga_per_hari',
        'durasi_hari',
        'subtotal',
        'kondisi_keluar',
        'kondisi_masuk',
        'keterangan',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'durasi_hari' => 'integer',
        'harga_per_hari' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(
            Penyewaan::class,
            'id_sewa',
            'id_sewa'
        );
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(
            Barang::class,
            'id_barang',
            'id_barang'
        );
    }

    public function detailBarang(): BelongsTo
    {
        return $this->belongsTo(
            DetailBarang::class,
            'id_detail_barang',
            'id_detail_barang'
        );
    }
}