<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    // ==========================================
    // MENAMPILKAN SEMUA PEMBAYARAN ADMIN
    // ==========================================

    public function index()
    {
        $pembayaran = Pembayaran::with([
            'penyewaan.pelanggan',
            'admin',
        ])->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $pembayaran,
        ]);
    }

    // ==========================================
    // MENAMPILKAN PEMBAYARAN MILIK PELANGGAN
    // ==========================================

    public function pembayaranPelanggan(Request $request)
    {
        $pelanggan = $request->user();

        if (!($pelanggan instanceof Pelanggan)) {
            return response()->json([
                'success' => false,
                'message' => 'Akses khusus pelanggan.',
            ], 403);
        }

        $pembayaran = Pembayaran::with([
            'penyewaan',
            'admin',
        ])
            ->whereHas('penyewaan', function ($query) use ($pelanggan) {
                $query->where(
                    'id_pelanggan',
                    $pelanggan->id_pelanggan
                );
            })
            ->latest()
            ->get();

        $totalPembayaran = $pembayaran
            ->where('status_pembayaran', 'berhasil')
            ->sum('jumlah_bayar');

        return response()->json([
            'success' => true,
            'total_pembayaran' => (float) $totalPembayaran,
            'jumlah_transaksi' => $pembayaran->count(),
            'data' => $pembayaran,
        ]);
    }

    // ==========================================
    // MENAMBAHKAN PEMBAYARAN
    // ==========================================

    public function store(Request $request)
    {
        $admin = $request->user();

        if (!($admin instanceof Admin)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat mencatat pembayaran.',
            ], 403);
        }

        $validated = $request->validate([
            'id_sewa' => 'required|exists:penyewaan,id_sewa',

            'id_admin' => 'prohibited',

            'jenis_pembayaran' => [
                'required',
                Rule::in(['sewa', 'denda']),
            ],

            'jumlah_bayar' => 'required|numeric|min:1',

            'metode_pembayaran' => [
                'required',
                Rule::in([
                    'tunai',
                    'transfer',
                    'e_wallet',
                    'qris',
                ]),
            ],

            'tanggal_bayar' => 'nullable|date',

            'status_pembayaran' => [
                'required',
                Rule::in(['menunggu', 'berhasil', 'ditolak']),
            ],

            'bukti_pembayaran' => 'nullable|string|max:255',

            'keterangan' => 'nullable|string',
        ]);

        $pembayaran = DB::transaction(function () use (
            $validated,
            $admin
        ) {
            $penyewaan = Penyewaan::where(
                'id_sewa',
                $validated['id_sewa']
            )->lockForUpdate()->firstOrFail();

            if ($penyewaan->status_sewa === 'dibatalkan') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Penyewaan yang dibatalkan tidak dapat menerima pembayaran.',
                ], 422));
            }

            // PEMERIKSAAN TOTAL PEMBAYARAN SEWA

            if (
                $validated['jenis_pembayaran'] === 'sewa' &&
                $validated['status_pembayaran'] === 'berhasil'
            ) {
                $totalTerbayar = Pembayaran::where(
                    'id_sewa',
                    $penyewaan->id_sewa
                )
                    ->where('jenis_pembayaran', 'sewa')
                    ->where('status_pembayaran', 'berhasil')
                    ->sum('jumlah_bayar');

                $totalSetelahPembayaran =
                    round((float) $totalTerbayar, 2) +
                    round((float) $validated['jumlah_bayar'], 2);

                if (
                    $totalSetelahPembayaran >
                    round((float) $penyewaan->total_biaya, 2)
                ) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Total pembayaran melebihi biaya sewa.',
                        'total_biaya' => $penyewaan->total_biaya,
                        'sudah_dibayar' => $totalTerbayar,
                        'sisa_pembayaran' => max(
                            0,
                            (float) $penyewaan->total_biaya -
                            (float) $totalTerbayar
                        ),
                    ], 422));
                }
            }

            // TANGGAL PEMBAYARAN

            $tanggalBayar = null;

            if ($validated['status_pembayaran'] === 'berhasil') {
                $tanggalBayar = $validated['tanggal_bayar'] ?? now();
            }

            // SIMPAN PEMBAYARAN

            return Pembayaran::create([
                'id_sewa' => $penyewaan->id_sewa,
                'id_admin' => $admin->id_admin,
                'jenis_pembayaran' => $validated['jenis_pembayaran'],
                'jumlah_bayar' => $validated['jumlah_bayar'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'tanggal_bayar' => $tanggalBayar,
                'status_pembayaran' => $validated['status_pembayaran'],
                'bukti_pembayaran' => $validated['bukti_pembayaran'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dicatat.',
            'data' => $pembayaran->load(
                'penyewaan',
                'admin'
            ),
        ], 201);
    }

    // ==========================================
    // MENAMPILKAN SATU PEMBAYARAN
    // ==========================================

    public function show(string $id)
    {
        $pembayaran = Pembayaran::with([
            'penyewaan.pelanggan',
            'admin',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $pembayaran,
        ]);
    }

    // ==========================================
    // MEMPERBARUI PEMBAYARAN
    // ==========================================

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status_pembayaran' => [
                'sometimes',
                'required',
                Rule::in(['menunggu', 'berhasil', 'ditolak']),
            ],

            'tanggal_bayar' => 'sometimes|nullable|date',

            'bukti_pembayaran' => 'sometimes|nullable|string|max:255',

            'keterangan' => 'sometimes|nullable|string',
        ]);

        $pembayaranAwal = Pembayaran::findOrFail($id);

        $pembayaran = DB::transaction(function () use (
            $validated,
            $pembayaranAwal,
            $id
        ) {
            $penyewaan = Penyewaan::where(
                'id_sewa',
                $pembayaranAwal->id_sewa
            )->lockForUpdate()->firstOrFail();

            $pembayaran = Pembayaran::where(
                'id_pembayaran',
                $id
            )->lockForUpdate()->firstOrFail();

            $statusBaru = $validated['status_pembayaran']
                ?? $pembayaran->status_pembayaran;

            // PEMERIKSAAN TOTAL PEMBAYARAN SEWA

            if (
                $pembayaran->jenis_pembayaran === 'sewa' &&
                $statusBaru === 'berhasil'
            ) {
                $totalTerbayarLainnya = Pembayaran::where(
                    'id_sewa',
                    $pembayaran->id_sewa
                )
                    ->where('jenis_pembayaran', 'sewa')
                    ->where('status_pembayaran', 'berhasil')
                    ->where(
                        'id_pembayaran',
                        '!=',
                        $pembayaran->id_pembayaran
                    )
                    ->sum('jumlah_bayar');

                $totalSetelahPembayaran =
                    round((float) $totalTerbayarLainnya, 2) +
                    round((float) $pembayaran->jumlah_bayar, 2);

                if (
                    $totalSetelahPembayaran >
                    round((float) $penyewaan->total_biaya, 2)
                ) {
                    abort(response()->json([
                        'success' => false,
                        'message' => 'Total pembayaran melebihi biaya sewa.',
                        'total_biaya' => $penyewaan->total_biaya,
                        'sudah_dibayar' => $totalTerbayarLainnya,
                        'sisa_pembayaran' => max(
                            0,
                            (float) $penyewaan->total_biaya -
                            (float) $totalTerbayarLainnya
                        ),
                    ], 422));
                }
            }

            // PENGELOLAAN TANGGAL PEMBAYARAN

            if ($statusBaru === 'berhasil') {
                if (
                    !array_key_exists('tanggal_bayar', $validated) ||
                    empty($validated['tanggal_bayar'])
                ) {
                    $validated['tanggal_bayar'] =
                        $pembayaran->tanggal_bayar ?? now();
                }
            } else {
                $validated['tanggal_bayar'] = null;
            }

            $pembayaran->update($validated);

            return $pembayaran->fresh()->load(
                'penyewaan',
                'admin'
            );
        });

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil diperbarui.',
            'data' => $pembayaran,
        ]);
    }

    // ==========================================
    // MENGHAPUS PEMBAYARAN
    // ==========================================

    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $pembayaranAwal = Pembayaran::findOrFail($id);

            Penyewaan::where(
                'id_sewa',
                $pembayaranAwal->id_sewa
            )->lockForUpdate()->firstOrFail();

            $pembayaran = Pembayaran::where(
                'id_pembayaran',
                $id
            )->lockForUpdate()->firstOrFail();

            if ($pembayaran->status_pembayaran === 'berhasil') {
                abort(response()->json([
                    'success' => false,
                    'message' => 'Pembayaran berhasil tidak dapat dihapus.',
                ], 422));
            }

            $pembayaran->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dihapus.',
        ]);
    }
}