<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_sewa',
        'id_admin',
        'jenis_pembayaran',
        'jumlah_bayar',
        'metode_pembayaran',
        'tanggal_bayar',
        'status_pembayaran',
        'bukti_pembayaran',
        'keterangan',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'tanggal_bayar' => 'datetime',
    ];

    public function penyewaan(): BelongsTo
    {
        return $this->belongsTo(
            Penyewaan::class,
            'id_sewa',
            'id_sewa'
        );
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(
            Admin::class,
            'id_admin',
            'id_admin'
        );
    }
}