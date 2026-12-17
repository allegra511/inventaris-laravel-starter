@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">RINGKASAN OPERASIONAL</p>
            <h1>Dashboard Inventaris</h1>
            <p class="muted">Pantau ketersediaan dan pergerakan barang dalam satu tempat.</p>
        </div>
        <span class="date-chip">{{ now()->translatedFormat('d F Y') }}</span>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="stats-grid">
        <div class="stat-card">
            <span>Total jenis barang</span>
            <strong>{{ $totalBarang }}</strong>
            <small>Item terdaftar</small>
        </div>

        <div class="stat-card">
            <span>Jumlah satuan stok</span>
            <strong>{{ $stokPerSatuan->count() }}</strong>
            <small>Jenis satuan yang digunakan</small>
        </div>

        <div class="stat-card">
            <span>Supplier</span>
            <strong>{{ $totalSupplier }}</strong>
            <small>Mitra pemasok</small>
        </div>

        <div class="stat-card warning-stat">
            <span>Stok minimum</span>
            <strong>{{ $stokKritis }}</strong>
            <small>Perlu diperhatikan</small>
        </div>
    </div>

    {{-- STOK BERDASARKAN SATUAN --}}
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Stok berdasarkan satuan</h2>
                <p class="muted">
                    Jumlah stok dipisahkan berdasarkan satuan barang.
                </p>
            </div>
        </div>

        @if($stokPerSatuan->isEmpty())
            <p class="empty-state">Belum ada data stok.</p>
        @else
            <div class="stats-grid">
                @foreach($stokPerSatuan as $stok)
                    <div class="stat-card">
                        <span>{{ strtoupper($stok->unit) }}</span>
                        <strong>{{ number_format($stok->total) }}</strong>
                        <small>Total stok {{ $stok->unit }}</small>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
    </div>

    <div class="content-grid">
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Barang perlu restock</h2>
                    <p class="muted">Jumlah saran restock dihitung otomatis dari target stok ideal.</p>
                </div>
                <a href="{{ route('barang.index') }}" class="text-link">Lihat barang</a>
            </div>

            @if($barangStokKritis->isEmpty())
                <p class="empty-state">Tidak ada barang dengan stok kritis.</p>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Stok</th>
                                <th>Minimum</th>
                                <th>Target</th>
                                <th>Saran tambah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($barangStokKritis as $barang)
                                <tr>
                                    <td>
                                        <strong>{{ $barang->name }}</strong>
                                        <small>{{ $barang->code }} · {{ $barang->location ?: 'Lokasi belum diatur' }}</small>
                                    </td>
                                    <td>
                                        <span class="status status-danger">
                                            {{ $barang->stock }} {{ $barang->unit }}
                                        </span>
                                    </td>
                                    <td>{{ $barang->minimum_stock }}</td>
                                    <td>{{ $barang->target_stock }}</td>
                                    <td>
                                        <strong>{{ $barang->jumlahRestockDisarankan() }} {{ $barang->unit }}</strong>
                                    </td>
                                    <td>
                                        @if($barang->jumlahRestockDisarankan() > 0)
                                            <a class="text-link"
                                                href="{{ route('transaksi.masuk', ['item_id' => $barang->id, 'quantity' => $barang->jumlahRestockDisarankan()]) }}">
                                                Buat restock
                                            </a>
                                        @else
                                            <span class="muted">Atur target stok</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="panel quick-actions">
            <h2>Aksi cepat</h2>
            <p class="muted">Catat pergerakan barang.</p>

            <a class="action-link" href="{{ route('transaksi.masuk') }}">
                <span class="action-icon plus">＋</span>
                <span>
                    <strong>Barang masuk</strong>
                    <small>Tambah stok dari supplier</small>
                </span>
            </a>

            <a class="action-link" href="{{ route('transaksi.keluar') }}">
                <span class="action-icon minus">−</span>
                <span>
                    <strong>Barang keluar</strong>
                    <small>Catat pengeluaran barang</small>
                </span>
            </a>

            <a class="action-link" href="{{ route('riwayat.index') }}">
                <span class="action-icon history">↺</span>
                <span>
                    <strong>Riwayat transaksi</strong>
                    <small>Lihat pergerakan barang</small>
                </span>
            </a>
        </section>
    </div>

    {{-- TRANSAKSI TERBARU --}}
    <section class="panel">
        <div class="panel-heading">
            <div>
                <h2>Transaksi terbaru</h2>
                <p class="muted">Lima transaksi barang masuk dan keluar terakhir.</p>
            </div>
            <a href="{{ route('riwayat.index') }}" class="text-link">Semua riwayat</a>
        </div>

        @if($transaksiTerbaru->isEmpty())
            <p class="empty-state">Belum ada transaksi.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor transaksi</th>
                            <th>Tanggal</th>
                            <th>Barang</th>
                            <th>Jenis transaksi</th>
                            <th>Pencatat / Supplier</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksiTerbaru as $trx)
                            <tr>
                                <td>{{ $trx->transaction_code ?: '—' }}</td>
                                <td>{{ $trx->date->format('d-m-Y') }}</td>
                                <td>{{ $trx->barang?->name ?? 'Barang dihapus' }}</td>
                                <td>
                                    @if($trx->tanda_jumlah === '+')
                                        <span class="status status-success">
                                            {{ $trx->jenis_transaksi }}
                                        </span>
                                    @else
                                        <span class="status status-danger">
                                            {{ $trx->jenis_transaksi }}
                                        </span>
                                    @endif
                                </td>
                                <td>{{ $trx->pihak_transaksi }}</td>
                                <td>
                                    @if($trx->tanda_jumlah === '+')
                                        <span class="status status-success">+{{ $trx->quantity }}</span>
                                    @else
                                        <span class="status status-danger">-{{ $trx->quantity }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection