<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    /**
     * Export rekap absensi ke Excel atau PDF.
     * Digunakan oleh Admin (semua kelas) dan Guru (kelas sendiri).
     */
    public function export(Request $request)
    {
        $request->validate([
            'format'     => 'required|in:excel,pdf',
            'kelas_id'   => 'nullable|exists:kelas,id',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
            'periode'    => 'nullable|in:mingguan,bulanan',
        ]);

        $user     = auth()->user();
        $format   = $request->format;
        $tglMulai = $request->tanggal_mulai;
        $tglAkhir = $request->tanggal_akhir;
        $kelasId  = $request->kelas_id;

        // Guru hanya boleh export kelasnya sendiri
        if ($user->role === 'guru') {
            $kelas = Kelas::where('guru_id', $user->id)->first();
            $kelasId = $kelas?->id;
        }

        $query = Absensi::with(['kelas.guru', 'siswa'])
            ->whereBetween('tanggal', [$tglMulai, $tglAkhir])
            ->orderBy('tanggal', 'asc')
            ->orderBy('kelas_id')
            ->orderBy('siswa_id');

        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        $rows = $query->get();

        $kelasList = Kelas::all()->keyBy('id');
        $filename  = 'Rekap_Absensi_Skillo_' . $tglMulai . '_sd_' . $tglAkhir;

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('exports.pdf', compact('rows', 'kelasList', 'tglMulai', 'tglAkhir'))
                      ->setPaper('a4', 'landscape');
            return $pdf->download($filename . '.pdf');
        }

        // Excel via HTML
        $html = view('exports.excel', compact('rows', 'kelasList', 'tglMulai', 'tglAkhir'))->render();

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '.xls"');
    }
}
