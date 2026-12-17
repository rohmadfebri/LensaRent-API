<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\DetailPenyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    // ==========================================
    // MENAMPILKAN SEMUA BARANG
    // ==========================================

    public function index()
    {
        $barang = Barang::with([
            'kategori',
            'detailBarang',
        ])->latest()->get();

        $barang->each(function ($item) {
            $this->tambahkanFotoUrl($item);
        });

        return response()->json([
            'success' => true,
            'data' => $barang,
        ]);
    }


    // ==========================================
    // MENAMBAHKAN BARANG
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori' => 'required|exists:kategori,id_kategori',

            'nama_barang' => 'required|string|max:255',

            'jenis_barang' => [
                'required',
                Rule::in([
                    'kamera',
                    'lensa',
                    'aksesoris',
                ]),
            ],

            'harga_sewa' => 'required|numeric|min:0',

            'stok' => 'required|integer|min:0',

            'deskripsi' => 'nullable|string',

            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store(
                'barang',
                'public'
            );
        }

        try {
            unset($validated['foto']);

            $validated['foto'] = $fotoPath;

            $barang = Barang::create($validated);

        } catch (\Throwable $e) {

            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $e;
        }

        $barang->load('kategori', 'detailBarang');

        $this->tambahkanFotoUrl($barang);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil ditambahkan.',
            'data' => $barang,
        ], 201);
    }


    // ==========================================
    // MENAMPILKAN SATU BARANG
    // ==========================================

    public function show(string $id)
    {
        $barang = Barang::with([
            'kategori',
            'detailBarang',
        ])->findOrFail($id);

        $this->tambahkanFotoUrl($barang);

        return response()->json([
            'success' => true,
            'data' => $barang,
        ]);
    }


    // ==========================================
    // MEMPERBARUI BARANG
    // ==========================================

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_kategori' => 'sometimes|required|exists:kategori,id_kategori',

            'nama_barang' => 'sometimes|required|string|max:255',

            'jenis_barang' => [
                'sometimes',
                'required',
                Rule::in([
                    'kamera',
                    'lensa',
                    'aksesoris',
                ]),
            ],

            'harga_sewa' => 'sometimes|required|numeric|min:0',

            'stok' => 'sometimes|required|integer|min:0',

            'deskripsi' => 'sometimes|nullable|string',

            'foto' => 'sometimes|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Simpan informasi foto sebelum menghapus
        // field foto dari data yang akan di-update.
        $fotoDikirim = array_key_exists('foto', $validated);

        $fotoDikosongkan = $fotoDikirim &&
            $validated['foto'] === null;

        $fotoLama = null;
        $fotoBaru = null;

        try {

            $barang = DB::transaction(function () use (
                $validated,
                $request,
                $id,
                $fotoDikirim,
                $fotoDikosongkan,
                &$fotoLama,
                &$fotoBaru
            ) {

                $barang = Barang::where(
                    'id_barang',
                    $id
                )->lockForUpdate()->firstOrFail();


                // ======================================
                // PEMERIKSAAN PERUBAHAN STOK
                // ======================================

                if (array_key_exists('stok', $validated)) {

                    $jumlahUnitTerdaftar = $barang
                        ->detailBarang()
                        ->count();

                    $jumlahSedangTerikat = DetailPenyewaan::where(
                        'id_barang',
                        $barang->id_barang
                    )
                        ->whereHas('penyewaan', function ($query) {
                            $query->whereIn('status_sewa', [
                                'menunggu',
                                'dikonfirmasi',
                                'sedang_disewa',
                            ]);
                        })
                        ->sum('jumlah');

                    $stokMinimum = max(
                        $jumlahUnitTerdaftar,
                        $jumlahSedangTerikat
                    );

                    if ($validated['stok'] < $stokMinimum) {
                        abort(response()->json([
                            'success' => false,
                            'message' => 'Stok tidak boleh lebih kecil dari jumlah unit terdaftar atau barang yang masih terikat penyewaan.',
                            'stok_minimum' => $stokMinimum,
                            'unit_terdaftar' => $jumlahUnitTerdaftar,
                            'barang_terikat' => $jumlahSedangTerikat,
                        ], 422));
                    }
                }


                // ======================================
                // MENGHAPUS FIELD FOTO DARI VALIDATED
                // ======================================

                unset($validated['foto']);


                // ======================================
                // UPLOAD FOTO BARU
                // ======================================

                if ($request->hasFile('foto')) {

                    $fotoBaru = $request->file('foto')->store(
                        'barang',
                        'public'
                    );

                    $fotoLama = $barang->foto;

                    $validated['foto'] = $fotoBaru;
                }


                // ======================================
                // MENGHAPUS FOTO LAMA
                // ======================================

                elseif ($fotoDikosongkan) {

                    $fotoLama = $barang->foto;

                    $validated['foto'] = null;
                }


                // ======================================
                // UPDATE DATA BARANG
                // ======================================

                $barang->update($validated);

                return $barang->fresh()->load(
                    'kategori',
                    'detailBarang'
                );
            });

        } catch (\Throwable $e) {

            // Jika proses gagal, hapus foto baru
            // agar tidak meninggalkan file sampah.
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $e;
        }


        // Hapus foto lama setelah database berhasil di-update.
        if ($fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        $this->tambahkanFotoUrl($barang);

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil diperbarui.',
            'data' => $barang,
        ]);
    }


    // ==========================================
    // MENGHAPUS BARANG
    // ==========================================

    public function destroy(string $id)
    {
        $barang = Barang::findOrFail($id);

        if (
            $barang->detailBarang()->exists() ||
            $barang->detailPenyewaan()->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Barang tidak dapat dihapus karena masih memiliki data terkait.',
            ], 422);
        }

        $foto = $barang->foto;

        DB::transaction(function () use ($barang) {
            $barang->delete();
        });

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return response()->json([
            'success' => true,
            'message' => 'Barang berhasil dihapus.',
        ]);
    }


    // ==========================================
    // URL FOTO BARANG
    // ==========================================

    private function tambahkanFotoUrl(Barang $barang)
    {
        $barang->setAttribute(
            'foto_url',
            $barang->foto
                ? asset('storage/' . ltrim($barang->foto, '/'))
                : null
        );

        return $barang;
    }
}