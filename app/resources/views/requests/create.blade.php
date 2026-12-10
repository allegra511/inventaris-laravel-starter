@extends('layouts.app')
@section('title', 'Ajukan Permintaan Barang')
@section('content')
<div class="page-heading"><div><p class="eyebrow">PERMINTAAN KARYAWAN</p><h1>Ajukan Permintaan Barang</h1><p class="muted">Permintaan akan diperiksa Petugas Gudang. Stok tidak langsung berkurang.</p></div><a class="btn btn-outline" href="{{ route('permintaan.index') }}">Permintaan saya</a></div>
<section class="panel form-panel"><form method="POST" action="{{ route('permintaan.store') }}" class="form-stack">
@csrf
<label>Barang<select name="item_id" required><option value="">Pilih barang</option>@foreach($barangs as $barang)<option value="{{ $barang->id }}" @selected(old('item_id') == $barang->id)>{{ $barang->code }} — {{ $barang->name }} (stok tersedia: {{ $barang->stock }} {{ $barang->unit }})</option>@endforeach</select></label>
<label>Jumlah yang diminta<input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required></label>
<label>Alasan / Keperluan<textarea name="reason" rows="4" maxlength="1000" required>{{ old('reason') }}</textarea></label>
<p class="hint">Stok akan dikurangi setelah Petugas Gudang menyerahkan barang dan mengonfirmasi penyerahan.</p>
<div class="form-actions"><a class="btn btn-outline" href="{{ route('permintaan.index') }}">Batal</a><button class="btn btn-primary">Kirim permintaan</button></div>
</form></section>
@endsection
