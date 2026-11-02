@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')

{{-- Header Kelas --}}
@if($kelas)
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-0">{{ $kelas->nama_kelas }}</h5>
        <p class="text-muted small mb-0">
            Pengajar: <strong>{{ auth()->user()->name }}</strong>
            &nbsp;|&nbsp;
            <span id="currentDate" class="text-muted"></span>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <button class="btn btn-outline-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalExport">
            <i class="bi bi-file-earmark-arrow-down me-1"></i>Export Rekap
        </button>
        <span class="badge bg-primary-subtle text-primary border border-primary px-3 py-2 fs-6">
            Jurnal: <strong id="badgeTanggal"></strong>
        </span>
    </div>
</div>
@else
<div class="alert alert-warning d-flex align-items-center mb-4">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <div>Anda belum ditugaskan ke kelas manapun. Hubungi Administrator untuk penugasan kelas.</div>
</div>
@endif

@if($kelas)
{{-- Pilih Tanggal --}}
<div class="card mb-4">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('guru.dashboard') }}" class="d-flex align-items-center gap-3 flex-wrap">
            <label class="form-label fw-semibold small mb-0">Tanggal Jurnal:</label>
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control form-control-sm" style="width:auto"
                   onchange="this.form.submit()">
            <a href="{{ route('guru.dashboard') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-calendar-today me-1"></i>Hari Ini
            </a>
        </form>
    </div>
</div>

{{-- Form Absensi & Jurnal --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-journal-text me-2 text-primary"></i>
            Absensi & Jurnal — {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}
        </h6>
        <span class="badge bg-light text-dark border">{{ $kelas->siswa->count() }} Siswa</span>
    </div>
    <div class="card-body p-0">
        @if($kelas->siswa->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-people" style="font-size:2rem;"></i>
                <p class="mt-2">Belum ada siswa di kelas ini.<br>Hubungi Admin untuk mendaftarkan siswa.</p>
            </div>
        @else
        <form action="{{ route('guru.absensi.simpan') }}" method="POST">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3" style="width:4%">No</th>
                            <th class="py-3" style="width:12%">NIM</th>
                            <th class="py-3" style="width:20%">Nama Siswa</th>
                            <th class="py-3" style="width:34%">Status Kehadiran</th>
                            <th class="py-3" style="width:30%">Catatan Progres (Notes)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kelas->siswa as $i => $siswa)
                        @php
                            $absen  = $absensiHari[$siswa->id] ?? null;
                            $status = $absen?->status ?? 'hadir';
                            $notes  = $absen?->notes ?? '';
                        @endphp
                        <tr>
                            <td class="px-4 fw-semibold text-muted">{{ $i + 1 }}</td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace">{{ $siswa->nim }}</span>
                            </td>
                            <td class="fw-semibold">{{ $siswa->nama }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                               name="absensi[{{ $siswa->id }}]"
                                               id="hadir_{{ $siswa->id }}" value="hadir"
                                               {{ $status === 'hadir' ? 'checked' : '' }}>
                                        <label class="form-check-label text-success fw-medium small" for="hadir_{{ $siswa->id }}">
                                            Hadir
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                               name="absensi[{{ $siswa->id }}]"
                                               id="sakit_{{ $siswa->id }}" value="sakit"
                                               {{ $status === 'sakit' ? 'checked' : '' }}>
                                        <label class="form-check-label text-warning fw-medium small" for="sakit_{{ $siswa->id }}">
                                            Sakit
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                               name="absensi[{{ $siswa->id }}]"
                                               id="izin_{{ $siswa->id }}" value="izin"
                                               {{ $status === 'izin' ? 'checked' : '' }}>
                                        <label class="form-check-label text-info fw-medium small" for="izin_{{ $siswa->id }}">
                                            Izin
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio"
                                               name="absensi[{{ $siswa->id }}]"
                                               id="alfa_{{ $siswa->id }}" value="alfa"
                                               {{ $status === 'alfa' ? 'checked' : '' }}>
                                        <label class="form-check-label text-danger fw-medium small" for="alfa_{{ $siswa->id }}">
                                            Alpa
                                        </label>
                                    </div>
                                </div>
                            </td>
                            <td class="py-2 pe-4">
                                <input type="text" class="form-control form-control-sm bg-light"
                                       name="notes[{{ $siswa->id }}]"
                                       value="{{ $notes }}"
                                       placeholder="Perkembangan project hari ini...">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white border-top text-end py-3 px-4">
                <button type="submit" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-save me-2"></i>Simpan Jurnal & Absensi
                </button>
            </div>
        </form>
        @endif
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    const now = new Date();
    const opts = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
    const formatted = now.toLocaleDateString('id-ID', opts);
    const el1 = document.getElementById('currentDate');
    const el2 = document.getElementById('badgeTanggal');
    if (el1) el1.textContent = formatted;
    if (el2) el2.textContent = formatted;
</script>
@endpush
