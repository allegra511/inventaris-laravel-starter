<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\PermintaanBarang;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isKaryawan()) {
            $permintaanSaya = PermintaanBarang::with('barang')
                ->where('employee_id', $user->id);

            return view('dashboard-karyawan', [
                'totalBarang' => Barang::count(),
                'menunggu' => (clone $permintaanSaya)->where('status', 'pending')->count(),
                'disetujui' => (clone $permintaanSaya)->where('status', 'approved')->count(),
                'selesai' => (clone $permintaanSaya)->where('status', 'completed')->count(),
                'permintaanTerbaru' => (clone $permintaanSaya)->latest()->limit(5)->get(),
            ]);
        }

        // Ambil 5 transaksi barang masuk terakhir.
        $barangMasuk = BarangMasuk::with(['barang', 'supplier'])
            ->latest('date')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(function ($trx) {
                $trx->setAttribute('jenis_transaksi', 'Barang Masuk');
                $trx->setAttribute('pihak_transaksi', $trx->supplier?->name ?? '—');
                $trx->setAttribute('tanda_jumlah', '+');

                return $trx;
            });

        // Ambil 5 transaksi barang keluar terakhir.
        $barangKeluar = BarangKeluar::with(['barang', 'user'])
            ->latest('date')
            ->latest('id')
            ->limit(5)
            ->get()
            ->map(function ($trx) {
                $jenis = $trx->stock_request_id
                    ? 'Penyerahan Karyawan'
                    : 'Barang Keluar';

                $trx->setAttribute('jenis_transaksi', $jenis);
                $trx->setAttribute('pihak_transaksi', $trx->user?->name ?? '—');
                $trx->setAttribute('tanda_jumlah', '-');

                return $trx;
            });

        // Gabungkan dan urutkan berdasarkan tanggal serta ID terbaru.
        $transaksiTerbaru = $barangMasuk
            ->concat($barangKeluar)
            ->sort(function ($a, $b) {
                $perbandinganTanggal = $b->date->timestamp <=> $a->date->timestamp;

                return $perbandinganTanggal !== 0
                    ? $perbandinganTanggal
                    : ($b->id <=> $a->id);
            })
            ->take(5)
            ->values();

        return view('dashboard', [
            'totalBarang' => Barang::count(),
            'totalSupplier' => Supplier::count(),
            'stokKritis' => Barang::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'stokPerSatuan' => Barang::selectRaw('unit, SUM(stock) as total')
                ->groupBy('unit')
                ->orderBy('unit')
                ->get(),
            'barangStokKritis' => Barang::with('kategori')
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->orderBy('stock')
                ->limit(8)
                ->get(),
            'transaksiTerbaru' => $transaksiTerbaru,
        ]);
    }
}
