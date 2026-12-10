<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\PermintaanBarang;
use App\Services\BarangKeluarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PermintaanBarangController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = PermintaanBarang::with(['barang', 'karyawan', 'pemeriksa', 'penyerah'])->latest();
        if ($user->isKaryawan()) {
            $query->where('employee_id', $user->id);
        } else {
            abort_unless($user->canManageInventory(), 403);
        }

        $permintaans = $query->paginate(15);
        $jumlahMenunggu = PermintaanBarang::where('status', 'pending')->count();
        return view('requests.index', compact('permintaans', 'jumlahMenunggu'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isKaryawan(), 403, 'Hanya Karyawan yang dapat mengajukan permintaan.');
        $barangs = Barang::where('stock', '>', 0)->orderBy('name')->get();
        return view('requests.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isKaryawan(), 403);
        $data = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $barang = Barang::findOrFail($data['item_id']);
        if ($data['quantity'] > $barang->stock) {
            throw ValidationException::withMessages(['quantity' => "Jumlah melebihi stok tersedia ({$barang->stock} {$barang->unit})."]);
        }

        PermintaanBarang::create([
            'item_id' => $barang->id,
            'employee_id' => $request->user()->id,
            'quantity' => $data['quantity'],
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('permintaan.index')->with('success', 'Permintaan barang berhasil dikirim dan menunggu persetujuan Petugas Gudang.');
    }

    public function approve(PermintaanBarang $permintaan)
    {
        abort_unless(auth()->user()->canManageInventory(), 403);
        if ($permintaan->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $permintaan->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'review_note' => request('review_note'),
        ]);

        return back()->with('success', 'Permintaan disetujui. Stok belum dikurangi sampai barang diserahkan.');
    }

    public function reject(Request $request, PermintaanBarang $permintaan)
    {
        abort_unless(auth()->user()->canManageInventory(), 403);
        $data = $request->validate(['review_note' => ['required', 'string', 'max:1000']]);
        if ($permintaan->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $permintaan->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'review_note' => $data['review_note'],
        ]);

        return back()->with('success', 'Permintaan berhasil ditolak.');
    }

    public function handover(PermintaanBarang $permintaan)
    {
        abort_unless(auth()->user()->canManageInventory(), 403);
        if ($permintaan->status !== 'approved') {
            return back()->with('error', 'Hanya permintaan yang disetujui yang dapat diserahkan.');
        }

        DB::transaction(function () use ($permintaan) {
            $locked = PermintaanBarang::query()->lockForUpdate()->findOrFail($permintaan->id);
            if ($locked->status !== 'approved') {
                throw ValidationException::withMessages(['permintaan' => 'Status permintaan sudah berubah. Muat ulang halaman.']);
            }

            $transaksi = (new BarangKeluarService(
                (int) $locked->item_id,
                (int) $locked->quantity,
                now()->toDateString(),
                (int) auth()->id(),
                'Penyerahan permintaan karyawan #' . $locked->id . ': ' . $locked->reason,
            ))->prosesTransaksi();

            $transaksi->update(['stock_request_id' => $locked->id]);
            $locked->update([
                'status' => 'completed',
                'handed_over_by' => auth()->id(),
                'handed_over_at' => now(),
            ]);
        });

        return back()->with('success', 'Barang telah diserahkan, transaksi barang keluar tercatat, dan stok berhasil dikurangi.');
    }
}
