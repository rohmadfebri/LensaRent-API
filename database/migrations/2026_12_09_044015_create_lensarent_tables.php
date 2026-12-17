<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ==========================================
        // 1. TABEL ADMIN
        // ==========================================

        Schema::create('admin', function (Blueprint $table) {
            $table->id('id_admin');

            $table->string('nama_admin', 100);
            $table->string('username', 50)->unique();
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->string('no_hp', 20)->nullable();

            $table->timestamps();
        });

        // ==========================================
        // 2. TABEL PELANGGAN
        // ==========================================

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id('id_pelanggan');

            $table->string('nama_pelanggan', 100);
            $table->string('username', 50)->unique();
            $table->string('email', 100)->unique();
            $table->string('password');
            $table->string('no_hp', 20)->nullable();
            $table->text('alamat')->nullable();

            $table->timestamps();
        });

        // ==========================================
        // 3. TABEL KATEGORI
        // ==========================================

        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');

            $table->string('nama_kategori', 100);
            $table->text('deskripsi')->nullable();

            $table->timestamps();
        });

        // ==========================================
        // 4. TABEL BARANG
        // ==========================================

        Schema::create('barang', function (Blueprint $table) {
            $table->id('id_barang');

            $table->unsignedBigInteger('id_kategori');

            $table->string('nama_barang', 100);

            $table->enum('jenis_barang', [
                'kamera',
                'lensa',
                'aksesoris',
            ]);

            $table->decimal('harga_sewa', 12, 2);
            $table->unsignedInteger('stok')->default(0);

            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();

            $table->timestamps();

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });

        // ==========================================
        // 5. TABEL DETAIL BARANG
        // ==========================================

        Schema::create('detail_barang', function (Blueprint $table) {
            $table->id('id_detail_barang');

            $table->unsignedBigInteger('id_barang');

            $table->string('kode_unit', 50)->unique();

            $table->enum('kondisi', [
                'baik',
                'rusak_ringan',
                'rusak_berat',
                'hilang',
            ])->default('baik');

            $table->enum('status_unit', [
                'tersedia',
                'disewa',
                'perawatan',
            ])->default('tersedia');

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('id_barang')
                ->references('id_barang')
                ->on('barang')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });

        // ==========================================
        // 6. TABEL PENYEWAAN
        // PENYEWAAN DAN PENGEMBALIAN DIGABUNG
        // ==========================================

        Schema::create('penyewaan', function (Blueprint $table) {
            $table->id('id_sewa');

            $table->unsignedBigInteger('id_pelanggan');

            // Admin yang menyerahkan barang
            $table->unsignedBigInteger('id_admin_serah')->nullable();

            // Admin yang menerima pengembalian
            $table->unsignedBigInteger('id_admin_terima')->nullable();

            $table->dateTime('tanggal_pesan')->useCurrent();

            $table->date('tanggal_sewa');
            $table->date('tanggal_kembali');

            // Diisi ketika barang dikembalikan
            $table->dateTime('tanggal_pengembalian')->nullable();

            $table->decimal('total_biaya', 12, 2)->default(0);

            $table->enum('status_sewa', [
                'menunggu',
                'dikonfirmasi',
                'sedang_disewa',
                'selesai',
                'dibatalkan',
            ])->default('menunggu');

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('id_pelanggan')
                ->references('id_pelanggan')
                ->on('pelanggan')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_admin_serah')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_admin_terima')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });

        // ==========================================
        // 7. TABEL DETAIL PENYEWAAN
        // id_detail_barang BOLEH NULL
        // KONDISI BARANG MASUK DICATAT DI SINI
        // ==========================================

        Schema::create('detail_penyewaan', function (Blueprint $table) {
            $table->id('id_detail_sewa');

            $table->unsignedBigInteger('id_sewa');
            $table->unsignedBigInteger('id_barang');

            // Tidak wajib mengisi unit barang tertentu
            $table->unsignedBigInteger('id_detail_barang')->nullable();

            $table->unsignedInteger('jumlah')->default(1);

            $table->decimal('harga_per_hari', 12, 2);
            $table->unsignedInteger('durasi_hari');

            $table->decimal('subtotal', 12, 2);

            // Kondisi ketika barang diserahkan
            $table->enum('kondisi_keluar', [
                'baik',
                'rusak_ringan',
                'rusak_berat',
            ])->default('baik');

            // Kondisi ketika barang diterima kembali
            $table->enum('kondisi_masuk', [
                'baik',
                'rusak_ringan',
                'rusak_berat',
                'hilang',
            ])->nullable();

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('penyewaan')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_barang')
                ->references('id_barang')
                ->on('barang')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_detail_barang')
                ->references('id_detail_barang')
                ->on('detail_barang')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });

        // ==========================================
        // 8. TABEL PEMBAYARAN
        // TERHUBUNG DENGAN ADMIN DAN PENYEWAAN
        // ==========================================

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->unsignedBigInteger('id_sewa');
            $table->unsignedBigInteger('id_admin');

            $table->enum('jenis_pembayaran', [
                'sewa',
                'denda',
            ]);

            $table->decimal('jumlah_bayar', 12, 2);

            $table->enum('metode_pembayaran', [
                'tunai',
                'transfer',
                'e_wallet',
            ])->default('tunai');

            $table->dateTime('tanggal_bayar')->nullable();

            $table->enum('status_pembayaran', [
                'menunggu',
                'berhasil',
                'ditolak',
            ])->default('menunggu');

            $table->string('bukti_pembayaran')->nullable();

            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->foreign('id_sewa')
                ->references('id_sewa')
                ->on('penyewaan')
                ->onUpdate('cascade')
                ->onDelete('restrict');

            $table->foreign('id_admin')
                ->references('id_admin')
                ->on('admin')
                ->onUpdate('cascade')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('detail_penyewaan');
        Schema::dropIfExists('penyewaan');
        Schema::dropIfExists('detail_barang');
        Schema::dropIfExists('barang');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('pelanggan');
        Schema::dropIfExists('admin');
    }
};