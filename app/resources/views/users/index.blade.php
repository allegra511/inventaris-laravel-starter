@extends('layouts.app')
@section('title', 'Kelola Karyawan')
@section('content')
<div class="page-heading"><div><p class="eyebrow">MANAJEMEN PENGGUNA</p><h1>Data Karyawan</h1><p class="muted">Admin dapat membuat dan memperbarui akun Karyawan.</p></div><a class="btn btn-primary" href="{{ route('karyawan.create') }}">＋ Tambah Karyawan</a></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>Nama</th><th>Email</th><th>Tanggal dibuat</th><th>Aksi</th></tr></thead><tbody>
@forelse($users as $karyawan)<tr><td><strong>{{ $karyawan->name }}</strong></td><td>{{ $karyawan->email }}</td><td>{{ $karyawan->created_at->format('d-m-Y') }}</td><td class="actions"><a class="text-link" href="{{ route('karyawan.edit', $karyawan) }}">Edit</a><form method="POST" action="{{ route('karyawan.destroy', $karyawan) }}" onsubmit="return confirm('Hapus akun Karyawan ini?')">@csrf @method('DELETE')<button class="link-danger">Hapus</button></form></td></tr>
@empty<tr><td colspan="4" class="empty-state">Belum ada akun Karyawan.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $users->links() }}</div></section>
@endsection
