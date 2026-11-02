<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function dashboard()
    {
        $guru  = auth()->user();
        $kelas = Kelas::where('guru_id', $guru->id)
                      ->with(['siswa' => fn($q) => $q->orderBy('nama')])
                      ->first();

        $tanggal = request('tanggal', now()->format('Y-m-d'));

        $absensiHari = [];
        if ($kelas) {
            $absensiHari = Absensi::where('kelas_id', $kelas->id)
                ->where('tanggal', $tanggal)
                ->get()
                ->keyBy('siswa_id');
        }

        return view('guru.dashboard', compact('kelas', 'tanggal', 'absensiHari'));
    }

    public function simpanAbsensi(Request $request)
    {
        $data = $request->validate([
            'kelas_id'  => 'required|exists:kelas,id',
            'tanggal'   => 'required|date',
            'absensi'   => 'nullable|array',
            'absensi.*' => 'in:hadir,sakit,izin,alfa',
            'notes'     => 'nullable|array',
            'notes.*'   => 'nullable|string|max:500',
        ]);

        // Pastikan guru hanya bisa simpan absensi untuk kelas miliknya
        $kelas = Kelas::where('id', $data['kelas_id'])
                      ->where('guru_id', auth()->id())
                      ->firstOrFail();

        $absensiInput = $data['absensi'] ?? [];
        $notesInput   = $data['notes']   ?? [];

        foreach ($kelas->siswa as $siswa) {
            Absensi::updateOrCreate(
                [
                    'kelas_id' => $kelas->id,
                    'siswa_id' => $siswa->id,
                    'tanggal'  => $data['tanggal'],
                ],
                [
                    'status' => $absensiInput[$siswa->id] ?? 'hadir',
                    'notes'  => $notesInput[$siswa->id] ?? null,
                ]
            );
        }

        return back()->with('success', 'Absensi dan jurnal tanggal ' . $data['tanggal'] . ' berhasil disimpan!');
    }
}
