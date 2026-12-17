<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE pembayaran
            MODIFY metode_pembayaran
            ENUM('tunai', 'transfer', 'e_wallet', 'qris')
            NOT NULL DEFAULT 'tunai'
        ");
    }

    public function down(): void
    {
        DB::table('pembayaran')
            ->where('metode_pembayaran', 'qris')
            ->update([
                'metode_pembayaran' => 'transfer',
            ]);

        DB::statement("
            ALTER TABLE pembayaran
            MODIFY metode_pembayaran
            ENUM('tunai', 'transfer', 'e_wallet')
            NOT NULL DEFAULT 'tunai'
        ");
    }
};