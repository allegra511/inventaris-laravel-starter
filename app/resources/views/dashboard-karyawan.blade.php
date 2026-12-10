@extends('layouts.app')
@section('title', 'Dashboard Karyawan')
@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">AREA KARYAWAN</p>
        <h1>Dashboard Karyawan</h1>
        <p class="muted">Selamat datang, {{ auth()->user()->name }}. Pantau permintaan barang dan statusnya di sini.</p>
    </div>
    <span class="date-chip">{{ now()->translatedFormat('d F Y') }}</span>
</div>

<div class="stats-grid">
    <div class="stat-card"><span>Jenis barang tersedia</span><strong>{{ number_format($totalBarang) }}</strong><small>Barang yang dapat dilihat</small></div>
    <div class="stat-card warning-stat"><span>Menunggu persetujuan</span><strong>{{ number_format($menunggu) }}</strong><small>Permintaan sedang diperiksa</small></div>
    <div class="stat-card"><span>Disetujui</span><strong>{{ number_format($disetujui) }}</strong><small>Menunggu penyerahan</small></div>
    <div class="stat-card"><span>Selesai</span><strong>{{ number_format($selesai) }}</strong><small>Barang sudah diserahkan</small></div>
</div>

<div class="content-grid">
    <section class="panel">
        <div class="panel-heading">
            <div><h2>Permintaan Terbaru</h2><p class="muted">Lima permintaan barang terakhir yang kamu ajukan.</p></div>
            <a href="{{ route('permintaan.index') }}" class="text-link">Lihat semua</a>
        </div>
        @if($permintaanTerbaru->isEmpty())
            <p class="empty-state">Kamu belum memiliki permintaan barang.</p>
        @else
            <div class="table-wrap"><table>
                <thead><tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Status</th></tr></thead>
                <tbody>
                @foreach($permintaanTerbaru as $permintaan)
                    <tr>
                        <td>{{ $permintaan->created_at->format('d-m-Y') }}</td>
                        <td><strong>{{ $permintaan->barang?->name ?? 'Barang tidak tersedia' }}</strong></td>
                        <td>{{ $permintaan->quantity }} {{ $permintaan->barang?->unit }}</td>
                        <td><span class="status {{ $permintaan->status === 'rejected' ? 'status-danger' : ($permintaan->status === 'completed' ? 'status-success' : 'status-neutral') }}">{{ $permintaan->statusLabel() }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endif
    </section>

    <section class="panel quick-actions">
        <h2>Aksi Cepat</h2>
        <p class="muted">Akses fitur yang sering digunakan.</p>
        <a class="action-link" href="{{ route('barang.index') }}"><span class="action-icon history">▤</span><span><strong>Lihat Stok Barang</strong><small>Periksa barang dan jumlah stok tersedia</small></span></a>
        <a class="action-link" href="{{ route('permintaan.create') }}"><span class="action-icon plus">＋</span><span><strong>Ajukan Permintaan</strong><small>Buat permintaan barang baru</small></span></a>
        <a class="action-link" href="{{ route('permintaan.index') }}"><span class="action-icon minus">↺</span><span><strong>Permintaan Saya</strong><small>Pantau status dan riwayat permintaan</small></span></a>
    </section>
</div>
@endsection
