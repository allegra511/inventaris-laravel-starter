@extends('layouts.app')
@section('title', isset($karyawan) ? 'Edit Karyawan' : 'Tambah Karyawan')
@section('content')
<div class="page-heading"><div><p class="eyebrow">MANAJEMEN PENGGUNA</p><h1>{{ isset($karyawan) ? 'Edit Karyawan' : 'Tambah Karyawan' }}</h1><p class="muted">Akun ini akan memiliki hak akses sebagai Karyawan.</p></div></div>
<section class="panel form-panel"><form method="POST" action="{{ isset($karyawan) ? route('karyawan.update', $karyawan) : route('karyawan.store') }}" class="form-stack">
@csrf @if(isset($karyawan)) @method('PUT') @endif
<label>Nama lengkap<input name="name" value="{{ old('name', $karyawan->name ?? '') }}" required maxlength="255"></label>
<label>Email<input type="email" name="email" value="{{ old('email', $karyawan->email ?? '') }}" required maxlength="255"></label>
<label>Password<input type="password" name="password" {{ isset($karyawan) ? '' : 'required' }} minlength="8"><small class="hint">{{ isset($karyawan) ? 'Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.' }}</small></label>
<label>Konfirmasi Password<input type="password" name="password_confirmation" {{ isset($karyawan) ? '' : 'required' }} minlength="8"></label>
<div class="form-actions"><a class="btn btn-outline" href="{{ route('karyawan.index') }}">Batal</a><button class="btn btn-primary">Simpan akun</button></div>
</form></section>
@endsection
