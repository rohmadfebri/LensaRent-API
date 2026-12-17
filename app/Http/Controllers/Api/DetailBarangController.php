<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DetailBarangController extends Controller
{
    // ==========================================
    // MENAMPILKAN SEMUA UNIT BARANG
    // ==========================================

    public function index()
    {
        $detailBarang = DetailBarang::with('barang.kategori')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $detailBarang,
        ]);
    }


    // ==========================================
    // MENAMBAHKAN UNIT BARANG
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',

            'kode_unit' => 'required|string|max:100|unique:detail_barang,kode_unit',

            'kondisi' => [
                'required',
                Rule::in([
                    'baik',
                    'rusak_ringan',
                    'rusak_berat',
                ]),
            ],

            'status_unit' => [
                'required',
                Rule::in([
                    'tersedia',
                    'perawatan',
                ]),
            ],

            'keterangan' => 'nullable|string',
        ]);

        $detail = DB::transaction(function () use ($validated) {

            $barang = Barang::where(
                'id_barang',
                $validated['id_barang']
            )->lockForUpdate()->firstOrFail();

            // Barang rusak otomatis masuk perawatan
            if ($validated['kondisi'] !== 'baik') {
                $validated['status_unit'] = 'perawatan';
            }

            $detail = DetailBarang::create($validated);

            // Setiap unit fisik menambah stok satu
            $barang->increment('stok');

            return $detail->load('barang');
        });

        return response()->json([
            'success' => true,
            'message' => 'Unit barang berhasil ditambahkan.',
            'data' => $detail,
        ], 201);
    }


    // ==========================================
    // MENAMPILKAN SATU UNIT BARANG
    // ==========================================

    public function show(string $id)
    {
        $detail = DetailBarang::with('barang.kategori')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $detail,
        ]);
    }


    // ==========================================
    // MEMPERBARUI UNIT BARANG
    // ==========================================

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'kode_unit' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('detail_barang', 'kode_unit')
                    ->ignore($id, 'id_detail_barang'),
            ],

            'kondisi' => [
                'sometimes',
                'required',
                Rule::in([
                    'baik',
                    'rusak_ringan',
                    'rusak_berat',
                ]),
            ],

            'status_unit' => [
                'sometimes',
                'required',
                Rule::in([
                    'tersedia',
                    'perawatan',
                ]),
            ],

            'keterangan' => 'sometimes|nullable|string',
        ]);

        $detail = DB::transaction(function () use ($validated, $id) {

            $detail = DetailBarang::where(
                'id_detail_barang',
                $id
            )->lockForUpdate()->firstOrFail();

            // Unit yang sedang disewa tidak boleh diedit
            if ($detail->status_unit === 'disewa') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Unit sedang disewa dan tidak dapat diubah.',
                ], 422));
            }

            // Jika kondisi berubah menjadi rusak,
            // otomatis masukkan unit ke perawatan.
            if (
                isset($validated['kondisi']) &&
                $validated['kondisi'] !== 'baik'
            ) {
                $validated['status_unit'] = 'perawatan';
            }

            // Unit rusak tidak boleh diubah menjadi tersedia
            if (
                ($validated['status_unit'] ?? null) === 'tersedia' &&
                ($validated['kondisi'] ?? $detail->kondisi) !== 'baik'
            ) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Unit yang kondisinya rusak harus diperbaiki terlebih dahulu.',
                ], 422));
            }

            $detail->update($validated);

            return $detail->fresh()->load('barang');
        });

        return response()->json([
            'success' => true,
            'message' => 'Detail barang berhasil diperbarui.',
            'data' => $detail,
        ]);
    }


    // ==========================================
    // MENGHAPUS UNIT BARANG
    // ==========================================

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {

            $detail = DetailBarang::where(
                'id_detail_barang',
                $id
            )->lockForUpdate()->firstOrFail();

            // Tidak boleh menghapus unit yang pernah
            // digunakan dalam transaksi penyewaan.
            if ($detail->detailPenyewaan()->exists()) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Unit tidak dapat dihapus karena sudah memiliki riwayat penyewaan.',
                ], 422));
            }

            if ($detail->status_unit === 'disewa') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Unit sedang disewa dan tidak dapat dihapus.',
                ], 422));
            }

            $barang = Barang::where(
                'id_barang',
                $detail->id_barang
            )->lockForUpdate()->firstOrFail();

            $detail->delete();

            // Penghapusan unit mengurangi stok satu
            if ($barang->stok > 0) {
                $barang->decrement('stok');
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Unit barang berhasil dihapus dan stok diperbarui.',
        ]);
    }
}