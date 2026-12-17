<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->enum('metode_pembayaran', [
                'tunai',
                'transfer',
                'e_wallet',
                'qris',
            ])->default('tunai')->change();
        });
    }

    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->enum('metode_pembayaran', [
                'tunai',
                'transfer',
                'e_wallet',
            ])->default('tunai')->change();
        });
    }
};