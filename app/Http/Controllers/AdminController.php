<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $kelasList  = Kelas::with('guru')->withCount('siswa')->latest()->get();
        $totalGuru  = User::where('role', 'guru')->count();
        $totalSiswa = Siswa::count();
        $guruList   = User::where('role', 'guru')->orderBy('name')->get();

        return view('admin.dashboard', compact('kelasList', 'totalGuru', 'totalSiswa', 'guruList'));
    }

    // --- Manajemen Kelas ---
    public function storeKelas(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'guru_id'    => 'required|exists:users,id',
            'deskripsi'  => 'nullable|string|max:1000',
        ]);

        Kelas::create($data);

        return back()->with('success', 'Kelas "' . $data['nama_kelas'] . '" berhasil dibuat!');
    }

    public function updateKelas(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'guru_id'    => 'required|exists:users,id',
            'deskripsi'  => 'nullable|string|max:1000',
        ]);

        $kelas->update($data);

        return back()->with('success', 'Kelas berhasil diperbarui!');
    }

    public function destroyKelas(Kelas $kelas)
    {
        $kelas->delete();
        return back()->with('success', 'Kelas berhasil dihapus.');
    }

    // --- Input Siswa Massal ---
    public function storeSiswaMassal(Request $request)
    {
        $request->validate([
            'kelas_id'  => 'required|exists:kelas,id',
            'nim_list'  => 'required|string|max:5000',
        ]);

        $kelas   = Kelas::findOrFail($request->kelas_id);
        $nimList = array_map('trim', explode(',', $request->nim_list));
        $nimList = array_filter($nimList); // buang yang kosong

        $berhasil = 0;
        $gagal    = 0;

        foreach ($nimList as $nim) {
            $nim = strtoupper($nim);

            // Batasi panjang string NIM yang wajar
            if (strlen($nim) > 50) {
                $gagal++;
                continue;
            }

            // Cari atau buat siswa berdasarkan NIM
            $siswa = Siswa::firstOrCreate(['nim' => $nim], ['nama' => 'Siswa ' . $nim]);

            // Daftarkan ke kelas jika belum terdaftar
            if (!$kelas->siswa()->where('siswa_id', $siswa->id)->exists()) {
                $kelas->siswa()->attach($siswa->id);
                $berhasil++;
            } else {
                $gagal++;
            }
        }

        $msg = $berhasil . ' siswa berhasil didaftarkan ke kelas ' . $kelas->nama_kelas . '.';
        if ($gagal > 0) {
            $msg .= ' ' . $gagal . ' NIM sudah terdaftar (dilewati).';
        }

        return back()->with('success', $msg);
    }

    // --- Manajemen Guru ---
    public function storeGuru(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email'    => 'required|email|unique:users,email',
            'no_hp'    => 'nullable|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name'     => $data['name'],
            'username' => $data['username'],
            'email'    => $data['email'],
            'no_hp'    => $data['no_hp'] ?? null,
            'password' => Hash::make($data['password']),
            'role'     => 'guru',
        ]);

        return back()->with('success', 'Akun Guru "' . $data['name'] . '" berhasil dibuat!');
    }

    public function destroyGuru(User $user)
    {
        if ($user->role !== 'guru') {
            return back()->with('error', 'Akun bukan guru.');
        }
        $user->delete();
        return back()->with('success', 'Akun Guru berhasil dihapus.');
    }
}
