@extends('layouts.app')
@section('title', auth()->user()->isKaryawan() ? 'Permintaan Saya' : 'Persetujuan Permintaan')
@section('content')
<div class="page-heading"><div><p class="eyebrow">ALUR PERMINTAAN BARANG</p><h1>{{ auth()->user()->isKaryawan() ? 'Permintaan Saya' : 'Persetujuan Permintaan' }}</h1><p class="muted">{{ auth()->user()->isKaryawan() ? 'Pantau status permintaan barang yang telah Anda ajukan.' : 'Periksa, setujui, tolak, dan konfirmasi penyerahan barang.' }}</p></div>
@if(auth()->user()->isKaryawan())<a class="btn btn-primary" href="{{ route('permintaan.create') }}">＋ Ajukan permintaan</a>@else<span class="status status-danger">{{ $jumlahMenunggu }} menunggu</span>@endif</div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Karyawan</th><th>Barang</th><th>Jumlah</th><th>Alasan</th><th>Status</th><th>Catatan</th>@if(!auth()->user()->isKaryawan())<th>Aksi</th>@endif</tr></thead><tbody>
@forelse($permintaans as $permintaan)
<tr>
<td>{{ $permintaan->created_at->format('d-m-Y H:i') }}</td>
<td>{{ $permintaan->karyawan?->name ?? '—' }}</td>
<td><strong>{{ $permintaan->barang?->name ?? 'Barang tidak tersedia' }}</strong><small>{{ $permintaan->barang?->code ?? '' }}</small></td>
<td>{{ $permintaan->quantity }} {{ $permintaan->barang?->unit }}</td>
<td style="white-space:normal;min-width:170px">{{ $permintaan->reason }}</td>
<td><span class="status {{ $permintaan->status === 'rejected' ? 'status-danger' : ($permintaan->status === 'completed' ? 'status-success' : 'status-neutral') }}">{{ $permintaan->statusLabel() }}</span></td>
<td style="white-space:normal;min-width:150px">{{ $permintaan->review_note ?: '—' }}</td>
@if(!auth()->user()->isKaryawan())
<td class="actions">
@if($permintaan->status === 'pending')
<form method="POST" action="{{ route('permintaan.approve', $permintaan) }}">@csrf @method('PATCH')<button class="btn btn-primary btn-small">Setujui</button></form>
<form method="POST" action="{{ route('permintaan.reject', $permintaan) }}" onsubmit="return confirm('Tolak permintaan ini?')">@csrf @method('PATCH')<input type="text" name="review_note" placeholder="Alasan penolakan" required style="max-width:145px;padding:7px;border:1px solid #dfe4ec;border-radius:7px;font-size:11px"><button class="btn btn-outline btn-small">Tolak</button></form>
@elseif($permintaan->status === 'approved')
<form method="POST" action="{{ route('permintaan.handover', $permintaan) }}" onsubmit="return confirm('Konfirmasi barang sudah diserahkan? Stok akan dikurangi.')">@csrf @method('PATCH')<button class="btn btn-primary btn-small">Konfirmasi serahkan</button></form>
@else<span class="muted">{{ $permintaan->pemeriksa?->name ?? '' }}</span>
@endif
</td>
@endif
</tr>
@empty<tr><td colspan="{{ auth()->user()->isKaryawan() ? 7 : 8 }}" class="empty-state">Belum ada permintaan barang.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $permintaans->links() }}</div></section>
@endsection
