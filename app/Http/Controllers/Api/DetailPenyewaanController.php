<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pelanggan;
use App\Models\DetailPenyewaan;
use App\Models\Penyewaan;
use App\Models\Barang;
use App\Models\DetailBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DetailPenyewaanController extends Controller
{
    // ==========================================
    // MENAMPILKAN SEMUA DETAIL PENYEWAAN
    // ADMIN ONLY
    // ==========================================

    public function index()
    {
        $data = DetailPenyewaan::with([
            'penyewaan.pelanggan',
            'barang',
            'detailBarang',
        ])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }


    // ==========================================
    // MENAMBAHKAN BARANG KE PENYEWAAN
    // ADMIN DAN PELANGGAN
    // ==========================================

    public function store(Request $request)
    {
        $user = $request->user();

        if (!($user instanceof Admin) && !($user instanceof Pelanggan)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak diizinkan.',
            ], 403);
        }

        $validated = $request->validate([
            'id_sewa' => 'required|exists:penyewaan,id_sewa',
            'id_barang' => 'required|exists:barang,id_barang',
            'id_detail_barang' => 'nullable|exists:detail_barang,id_detail_barang',
            'jumlah' => 'required|integer|min:1',
            'durasi_hari' => 'required|integer|min:1',

            'kondisi_keluar' => [
                'required',
                Rule::in([
                    'baik',
                    'rusak_ringan',
                    'rusak_berat',
                ]),
            ],

            'keterangan' => 'nullable|string',
        ]);

        $detail = DB::transaction(function () use (
            $validated,
            $user
        ) {
            // Kunci transaksi penyewaan.
            $penyewaan = Penyewaan::where(
                'id_sewa',
                $validated['id_sewa']
            )->lockForUpdate()->firstOrFail();

            // Pelanggan hanya boleh menambahkan barang
            // ke penyewaan miliknya sendiri.
            if (
                $user instanceof Pelanggan &&
                (int) $penyewaan->id_pelanggan !== (int) $user->id_pelanggan
            ) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Kamu tidak memiliki akses ke penyewaan ini.',
                ], 403));
            }

            if ($penyewaan->status_sewa !== 'menunggu') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Barang hanya dapat ditambahkan pada penyewaan berstatus menunggu.',
                ], 422));
            }

            // Kunci barang.
            $barang = Barang::where(
                'id_barang',
                $validated['id_barang']
            )->lockForUpdate()->firstOrFail();

            // ======================================
            // PEMERIKSAAN RESERVASI STOK
            // ======================================

            $statusAktif = [
                'menunggu',
                'dikonfirmasi',
                'sedang_disewa',
            ];

            $jumlahTerpakai = DetailPenyewaan::where(
                'id_barang',
                $barang->id_barang
            )
                ->whereHas('penyewaan', function ($query) use ($statusAktif) {
                    $query->whereIn('status_sewa', $statusAktif);
                })
                ->sum('jumlah');

            $sisaStok = max(
                0,
                (int) $barang->stok - (int) $jumlahTerpakai
            );

            if ((int) $validated['jumlah'] > $sisaStok) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Stok tidak mencukupi karena sebagian barang sudah dipesan pada transaksi lain.',
                    'stok_total' => $barang->stok,
                    'stok_dipesan' => $jumlahTerpakai,
                    'stok_tersedia' => $sisaStok,
                ], 422));
            }


            // ======================================
            // PEMERIKSAAN UNIT FISIK
            // ======================================

            if (!empty($validated['id_detail_barang'])) {
                if ((int) $validated['jumlah'] !== 1) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Jika memilih unit fisik tertentu, jumlah harus 1.',
                    ], 422));
                }

                $unit = DetailBarang::where(
                    'id_detail_barang',
                    $validated['id_detail_barang']
                )->lockForUpdate()->first();

                if (!$unit) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Unit barang tidak ditemukan.',
                    ], 422));
                }

                if ((int) $unit->id_barang !== (int) $barang->id_barang) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Unit fisik tidak sesuai dengan barang yang dipilih.',
                    ], 422));
                }

                if (
                    $unit->status_unit !== 'tersedia' ||
                    $unit->kondisi !== 'baik'
                ) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Unit tidak tersedia atau kondisinya tidak layak disewa.',
                        'kode_unit' => $unit->kode_unit,
                    ], 422));
                }

                $unitSudahDipesan = DetailPenyewaan::where(
                    'id_detail_barang',
                    $unit->id_detail_barang
                )
                    ->whereHas('penyewaan', function ($query) use ($statusAktif) {
                        $query->whereIn('status_sewa', $statusAktif);
                    })
                    ->exists();

                if ($unitSudahDipesan) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Unit fisik sudah digunakan atau dipesan pada penyewaan lain.',
                        'kode_unit' => $unit->kode_unit,
                    ], 422));
                }
            }


            // ======================================
            // MENGHITUNG SUBTOTAL
            // ======================================

            $harga = $barang->harga_sewa;

            $subtotal = round(
                (float) $harga *
                (int) $validated['jumlah'] *
                (int) $validated['durasi_hari'],
                2
            );


            // ======================================
            // MENYIMPAN DETAIL PENYEWAAN
            // ======================================

            $detail = DetailPenyewaan::create([
                'id_sewa' => $penyewaan->id_sewa,
                'id_barang' => $barang->id_barang,
                'id_detail_barang' => $validated['id_detail_barang'] ?? null,
                'jumlah' => $validated['jumlah'],
                'harga_per_hari' => $harga,
                'durasi_hari' => $validated['durasi_hari'],
                'subtotal' => $subtotal,
                'kondisi_keluar' => $validated['kondisi_keluar'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);


            // ======================================
            // MENGHITUNG ULANG TOTAL PENYEWAAN
            // ======================================

            $totalBiaya = $penyewaan->detailPenyewaan()
                ->sum('subtotal');

            $penyewaan->update([
                'total_biaya' => $totalBiaya,
            ]);

            return $detail;
        });

        return response()->json([
            'success' => true,
            'message' => 'Detail penyewaan berhasil ditambahkan.',
            'data' => $detail->load(
                'penyewaan',
                'barang',
                'detailBarang'
            ),
        ], 201);
    }


    // ==========================================
    // MENAMPILKAN SATU DETAIL PENYEWAAN
    // ADMIN ONLY
    // ==========================================

    public function show(string $id)
    {
        $detail = DetailPenyewaan::with([
            'penyewaan.pelanggan',
            'barang',
            'detailBarang',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $detail,
        ]);
    }


    // ==========================================
    // MEMPERBARUI KONDISI BARANG SAAT KEMBALI
    // ADMIN ONLY
    // ==========================================

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'kondisi_masuk' => [
                'sometimes',
                'required',
                Rule::in([
                    'baik',
                    'rusak_ringan',
                    'rusak_berat',
                    'hilang',
                ]),
            ],

            'keterangan' => 'sometimes|nullable|string',
        ]);

        $detailAwal = DetailPenyewaan::findOrFail($id);

        $detail = DB::transaction(function () use (
            $validated,
            $detailAwal
        ) {
            $penyewaan = Penyewaan::where(
                'id_sewa',
                $detailAwal->id_sewa
            )->lockForUpdate()->firstOrFail();

            if ($penyewaan->status_sewa !== 'sedang_disewa') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Kondisi masuk hanya dapat dicatat ketika barang sedang disewa.',
                ], 422));
            }

            $detail = DetailPenyewaan::where(
                'id_detail_sewa',
                $detailAwal->id_detail_sewa
            )->lockForUpdate()->firstOrFail();

            $detail->update($validated);

            return $detail->fresh()->load([
                'penyewaan',
                'barang',
                'detailBarang',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Kondisi barang berhasil diperbarui.',
            'data' => $detail,
        ]);
    }


    // ==========================================
    // MENGHAPUS DETAIL PENYEWAAN
    // ADMIN ONLY
    // ==========================================

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $detailAwal = DetailPenyewaan::findOrFail($id);

            $penyewaan = Penyewaan::where(
                'id_sewa',
                $detailAwal->id_sewa
            )->lockForUpdate()->firstOrFail();

            if ($penyewaan->status_sewa !== 'menunggu') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Detail tidak dapat dihapus setelah penyewaan diproses.',
                ], 422));
            }

            $detail = DetailPenyewaan::where(
                'id_detail_sewa',
                $id
            )->lockForUpdate()->firstOrFail();

            $detail->delete();

            $totalBiaya = $penyewaan->detailPenyewaan()
                ->sum('subtotal');

            $penyewaan->update([
                'total_biaya' => $totalBiaya,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Detail penyewaan berhasil dihapus.',
        ]);
    }
}