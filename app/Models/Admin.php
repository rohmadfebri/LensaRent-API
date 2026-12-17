<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'admin';
    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'nama_admin',
        'username',
        'email',
        'password',
        'no_hp',
    ];

    protected $hidden = [
        'password',
    ];

    public function penyewaanDiserahkan(): HasMany
    {
        return $this->hasMany(
            Penyewaan::class,
            'id_admin_serah',
            'id_admin'
        );
    }

    public function penyewaanDiterima(): HasMany
    {
        return $this->hasMany(
            Penyewaan::class,
            'id_admin_terima',
            'id_admin'
        );
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'id_admin',
            'id_admin'
        );
    }
}