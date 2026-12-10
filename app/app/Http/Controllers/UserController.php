<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function adminOnly(): void { abort_unless(auth()->user()->isAdmin(), 403, 'Akses khusus Admin.'); }

    public function index()
    {
        $this->adminOnly();
        $users = User::where('role', 'karyawan')->orderBy('name')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $this->adminOnly();
        return view('users.form');
    }

    public function store(Request $request)
    {
        $this->adminOnly();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        User::create($data + ['role' => 'karyawan']);
        return redirect()->route('karyawan.index')->with('success', 'Akun Karyawan berhasil dibuat.');
    }

    public function edit(User $karyawan)
    {
        $this->adminOnly();
        abort_unless($karyawan->isKaryawan(), 404);
        return view('users.form', compact('karyawan'));
    }

    public function update(Request $request, User $karyawan)
    {
        $this->adminOnly();
        abort_unless($karyawan->isKaryawan(), 404);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($karyawan->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
        if (filled($data['password'] ?? null)) {
            $karyawan->update($data);
        } else {
            unset($data['password']);
            $karyawan->update($data);
        }
        return redirect()->route('karyawan.index')->with('success', 'Data Karyawan berhasil diperbarui.');
    }

    public function destroy(User $karyawan)
    {
        $this->adminOnly();
        abort_unless($karyawan->isKaryawan(), 404);
        if ($karyawan->permintaanBarang()->exists()) {
            return back()->with('error', 'Akun tidak dapat dihapus karena sudah memiliki riwayat permintaan barang.');
        }
        $karyawan->delete();
        return back()->with('success', 'Akun Karyawan berhasil dihapus.');
    }
}
