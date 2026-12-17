<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';
    protected $primaryKey = 'id_sewa';

    protected $fillable = [
        'id_pelanggan',
        'id_admin_serah',
        'id_admin_terima',
        'tanggal_pesan',
        'tanggal_sewa',
        'tanggal_kembali',
        'tanggal_pengembalian',
        'total_biaya',
        'status_sewa',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pesan' => 'datetime',
        'tanggal_sewa' => 'date',
        'tanggal_kembali' => 'date',
        'tanggal_pengembalian' => 'datetime',
        'total_biaya' => 'decimal:2',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            Pelanggan::class,
            'id_pelanggan',
            'id_pelanggan'
        );
    }

    public function adminPenyerah(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'id_admin_serah',
            'id_admin'
        );
    }

    public function adminPenerima(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'id_admin_terima',
            'id_admin'
        );
    }

    public function detailPenyewaan(): HasMany
    {
        return $this->hasMany(
            DetailPenyewaan::class,
            'id_sewa',
            'id_sewa'
        );
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_sewa',
            'id_sewa'
        );
    }
}