<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pelanggan;
use App\Models\Barang;
use App\Models\DetailBarang;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PenyewaanController extends Controller
{
    // ==========================================
    // MENAMPILKAN DATA PENYEWAAN
    // ADMIN: SEMUA DATA
    // PELANGGAN: DATA MILIK SENDIRI
    // ==========================================

    public function index(Request $request)
    {
        $user = $request->user();

        $query = Penyewaan::with([
            'pelanggan',
            'adminPenyerah',
            'adminPenerima',
            'detailPenyewaan.barang',
            'detailPenyewaan.detailBarang',
            'pembayaran',
        ]);

        if ($user instanceof Pelanggan) {
            $query->where('id_pelanggan', $user->id_pelanggan);
        } elseif (!($user instanceof Admin)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses tidak diizinkan.',
            ], 403);
        }

        $penyewaan = $query->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $penyewaan,
        ]);
    }


    // ==========================================
    // MEMBUAT PENYEWAAN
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

        $rules = [
            'tanggal_sewa' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_sewa',
            'catatan' => 'nullable|string',
        ];

        // Admin boleh memilih pelanggan.
        // Pelanggan tidak boleh menentukan ID pelanggan sendiri.
        if ($user instanceof Admin) {
            $rules['id_pelanggan'] = 'required|exists:pelanggan,id_pelanggan';
        } else {
            $rules['id_pelanggan'] = 'prohibited';
        }

        $validated = $request->validate($rules);

        $idPelanggan = $user instanceof Admin
            ? $validated['id_pelanggan']
            : $user->id_pelanggan;

        $penyewaan = Penyewaan::create([
            'id_pelanggan' => $idPelanggan,
            'tanggal_pesan' => now(),
            'tanggal_sewa' => $validated['tanggal_sewa'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'total_biaya' => 0,
            'status_sewa' => 'menunggu',
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan penyewaan berhasil dibuat.',
            'data' => $penyewaan->load('pelanggan'),
        ], 201);
    }


    // ==========================================
    // MENAMPILKAN SATU PENYEWAAN
    // ==========================================

    public function show(string $id)
    {
        $penyewaan = Penyewaan::with([
            'pelanggan',
            'adminPenyerah',
            'adminPenerima',
            'detailPenyewaan.barang',
            'detailPenyewaan.detailBarang',
            'pembayaran',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $penyewaan,
        ]);
    }


    // ==========================================
    // MENGUBAH STATUS PENYEWAAN
    // ADMIN ONLY
    // ==========================================

    public function update(Request $request, string $id)
    {
        $admin = $request->user();

        if (!($admin instanceof Admin)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat mengubah penyewaan.',
            ], 403);
        }

        $validated = $request->validate([
            'status_sewa' => [
                'sometimes',
                'required',
                Rule::in([
                    'menunggu',
                    'dikonfirmasi',
                    'sedang_disewa',
                    'dibatalkan',
                ]),
            ],

            'id_admin_serah' => 'prohibited',
            'id_admin_terima' => 'prohibited',
            'tanggal_pengembalian' => 'prohibited',
            'catatan' => 'sometimes|nullable|string',
        ]);

        $penyewaan = DB::transaction(function () use (
            $validated,
            $id,
            $admin
        ) {
            $penyewaan = Penyewaan::where(
                'id_sewa',
                $id
            )->lockForUpdate()->firstOrFail();

            $statusLama = $penyewaan->status_sewa;
            $statusBaru = $validated['status_sewa'] ?? $statusLama;

            if ($statusLama === 'selesai') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Penyewaan yang sudah selesai tidak dapat diubah.',
                ], 422));
            }

            $transisiDiizinkan = [
                'menunggu' => [
                    'menunggu',
                    'dikonfirmasi',
                    'dibatalkan',
                ],
                'dikonfirmasi' => [
                    'dikonfirmasi',
                    'sedang_disewa',
                    'dibatalkan',
                ],
                'sedang_disewa' => [
                    'sedang_disewa',
                ],
                'dibatalkan' => [
                    'dibatalkan',
                ],
            ];

            if (!in_array(
                $statusBaru,
                $transisiDiizinkan[$statusLama] ?? []
            )) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Perubahan status penyewaan tidak diizinkan.',
                ], 422));
            }

            if ($statusBaru === 'dibatalkan') {
                $adaPembayaranBerhasil = $penyewaan->pembayaran()
                    ->where('status_pembayaran', 'berhasil')
                    ->exists();

                if ($adaPembayaranBerhasil) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Penyewaan memiliki pembayaran berhasil dan tidak dapat dibatalkan.',
                    ], 422));
                }
            }

            // ======================================
            // PROSES PENYERAHAN BARANG
            // ======================================

            if (
                $statusLama !== 'sedang_disewa' &&
                $statusBaru === 'sedang_disewa'
            ) {
                if ($statusLama !== 'dikonfirmasi') {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Penyewaan harus dikonfirmasi terlebih dahulu.',
                    ], 422));
                }

                $detailPenyewaan = $penyewaan->detailPenyewaan()->get();

                if ($detailPenyewaan->isEmpty()) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Tambahkan barang ke penyewaan terlebih dahulu.',
                    ], 422));
                }

                $barangIds = $detailPenyewaan
                    ->pluck('id_barang')
                    ->unique();

                foreach ($barangIds as $barangId) {
                    $barang = Barang::where(
                        'id_barang',
                        $barangId
                    )->lockForUpdate()->firstOrFail();

                    $jumlahTerikat = DB::table('detail_penyewaan')
                        ->join(
                            'penyewaan',
                            'detail_penyewaan.id_sewa',
                            '=',
                            'penyewaan.id_sewa'
                        )
                        ->where(
                            'detail_penyewaan.id_barang',
                            $barangId
                        )
                        ->whereIn('penyewaan.status_sewa', [
                            'menunggu',
                            'dikonfirmasi',
                            'sedang_disewa',
                        ])
                        ->sum('detail_penyewaan.jumlah');

                    if ($jumlahTerikat > $barang->stok) {
                        abort(response()->json([
                            'success' => false,
                            'message' => 'Stok barang tidak mencukupi.',
                            'nama_barang' => $barang->nama_barang,
                            'stok' => $barang->stok,
                            'jumlah_terikat' => $jumlahTerikat,
                        ], 422));
                    }
                }

                foreach ($detailPenyewaan as $detail) {
                    if ($detail->id_detail_barang === null) {
                        continue;
                    }

                    $unit = DetailBarang::where(
                        'id_detail_barang',
                        $detail->id_detail_barang
                    )->lockForUpdate()->first();

                    if (!$unit) {
                        abort(response()->json([
                            'success' => false,
                            'message' => 'Unit barang tidak ditemukan.',
                        ], 422));
                    }

                    if ((int) $unit->id_barang !== (int) $detail->id_barang) {
                        abort(response()->json([
                            'success' => false,
                            'message' => 'Unit barang tidak sesuai dengan barang penyewaan.',
                        ], 422));
                    }

                    if ($unit->status_unit !== 'tersedia') {
                        abort(response()->json([
                            'success' => false,
                            'message' => 'Ada unit barang yang tidak tersedia.',
                            'kode_unit' => $unit->kode_unit,
                        ], 422));
                    }

                    if ($unit->kondisi !== 'baik') {
                        abort(response()->json([
                            'success' => false,
                            'message' => 'Unit barang harus dalam kondisi baik untuk disewakan.',
                            'kode_unit' => $unit->kode_unit,
                        ], 422));
                    }

                    if ((int) $detail->jumlah !== 1) {
                        abort(response()->json([
                            'success' => false,
                            'message' => 'Jumlah penyewaan untuk unit fisik harus satu.',
                            'kode_unit' => $unit->kode_unit,
                        ], 422));
                    }

                    $unit->update([
                        'status_unit' => 'disewa',
                    ]);
                }

                $penyewaan->id_admin_serah = $admin->id_admin;
            }

            if (isset($validated['status_sewa'])) {
                $penyewaan->status_sewa = $statusBaru;
            }

            if (array_key_exists('catatan', $validated)) {
                $penyewaan->catatan = $validated['catatan'];
            }

            $penyewaan->save();

            return $penyewaan->fresh()->load([
                'pelanggan',
                'adminPenyerah',
                'adminPenerima',
                'detailPenyewaan.barang',
                'detailPenyewaan.detailBarang',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Data penyewaan berhasil diperbarui.',
            'data' => $penyewaan,
        ]);
    }


    // ==========================================
    // PROSES PENGEMBALIAN BARANG
    // ADMIN ONLY
    // ==========================================

    public function pengembalian(Request $request, string $id)
    {
        $admin = $request->user();

        if (!($admin instanceof Admin)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat memproses pengembalian.',
            ], 403);
        }

        $validated = $request->validate([
            'id_admin_terima' => 'prohibited',
            'tanggal_pengembalian' => 'required|date',
            'catatan' => 'sometimes|nullable|string',
        ]);

        $penyewaan = DB::transaction(function () use (
            $validated,
            $id,
            $admin
        ) {
            $penyewaan = Penyewaan::where(
                'id_sewa',
                $id
            )->lockForUpdate()->firstOrFail();

            if ($penyewaan->status_sewa !== 'sedang_disewa') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Penyewaan belum berstatus sedang disewa.',
                ], 422));
            }

            $detailPenyewaan = $penyewaan->detailPenyewaan()->get();

            if ($detailPenyewaan->isEmpty()) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Detail barang penyewaan tidak ditemukan.',
                ], 422));
            }

            foreach ($detailPenyewaan as $detail) {
                if ($detail->id_detail_barang === null) {
                    continue;
                }

                if (!$detail->kondisi_masuk) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Kondisi masuk setiap unit harus dicatat sebelum pengembalian diselesaikan.',
                    ], 422));
                }

                $unit = DetailBarang::where(
                    'id_detail_barang',
                    $detail->id_detail_barang
                )->lockForUpdate()->first();

                if (!$unit) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Unit barang tidak ditemukan.',
                    ], 422));
                }

                if ($unit->status_unit !== 'disewa') {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Status unit tidak sesuai dengan proses pengembalian.',
                        'kode_unit' => $unit->kode_unit,
                    ], 422));
                }

                if ($detail->kondisi_masuk === 'hilang') {
                    $unit->update([
                        'status_unit' => 'perawatan',
                    ]);
                } else {
                    $statusUnit = $detail->kondisi_masuk === 'baik'
                        ? 'tersedia'
                        : 'perawatan';

                    $unit->update([
                        'kondisi' => $detail->kondisi_masuk,
                        'status_unit' => $statusUnit,
                    ]);
                }
            }

            $penyewaan->update([
                'id_admin_terima' => $admin->id_admin,
                'tanggal_pengembalian' => $validated['tanggal_pengembalian'],
                'status_sewa' => 'selesai',
                'catatan' => $validated['catatan'] ?? $penyewaan->catatan,
            ]);

            return $penyewaan->fresh()->load([
                'pelanggan',
                'adminPenyerah',
                'adminPenerima',
                'detailPenyewaan.barang',
                'detailPenyewaan.detailBarang',
                'pembayaran',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian berhasil dicatat.',
            'data' => $penyewaan,
        ]);
    }


    // ==========================================
    // MENGHAPUS PENYEWAAN
    // ADMIN ONLY
    // ==========================================

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $penyewaan = Penyewaan::where(
                'id_sewa',
                $id
            )->lockForUpdate()->firstOrFail();

            if (in_array($penyewaan->status_sewa, [
                'sedang_disewa',
                'selesai',
            ])) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Penyewaan yang sedang berlangsung atau sudah selesai tidak dapat dihapus.',
                ], 422));
            }

            if ($penyewaan->pembayaran()->exists()) {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Penyewaan memiliki data pembayaran dan tidak dapat dihapus.',
                ], 422));
            }

            $penyewaan->detailPenyewaan()->delete();
            $penyewaan->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Penyewaan berhasil dihapus.',
        ]);
    }
}