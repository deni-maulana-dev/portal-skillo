@extends('layouts.app')

@section('content')
<!-- HEADER -->
<header class="bg-white shadow-sm py-3 mb-4">
    <div class="container-fluid px-4">
        <div class="row align-items-center">

            <div class="col-4 text-start">
                <h6 class="fw-bold mb-1">Hallo, {{ Auth::user()->name }}</h6>
                <small class="text-muted" id="current-date"></small>
            </div>

            <div class="col-4 text-center">
                <h4 class="fw-bold text-primary mb-0">Skillo Academy</h4>
            </div>

            <div class="col-4 text-end">
                <div class="dropdown d-inline-block">
                    <a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=198754&color=fff&rounded=true&bold=true"
                            alt="Profile" width="45" height="45" class="rounded-circle shadow-sm border">
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="dropdownUser">
                        <li>
                            <div class="dropdown-item-text text-muted small">Masuk sebagai <br><strong class="text-dark">{{ Auth::user()->username }}</strong></div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form action="/logout" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger fw-semibold py-2">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</header>

<!-- BODY -->
<div class="container">

    <!-- Informasi Kelas Aktif -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1 text-dark">Kelas Game Development</h4>
            <p class="text-muted mb-0">Pengajar: {{ Auth::user()->name }}</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-success fw-semibold btn-sm" data-bs-toggle="modal" data-bs-target="#modalTarikAbsenGuru">
                <i class="bi bi-file-earmark-arrow-down"></i> Rekap Absensi
            </button>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-3 py-2 fs-6">
                Jurnal Harian: <span id="tgl-absen"></span>
            </span>
        </div>
    </div>

    <!-- Tabel Form Absensi -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <form action="/guru/simpan-absensi" method="POST">
                @csrf
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4 py-3" width="5%">No</th>
                                <th class="py-3" width="12%">NIM</th>
                                <th class="py-3" width="20%">Nama Siswa</th>
                                <th class="py-3" width="33%">Status Kehadiran</th>
                                <th class="px-4 py-3" width="30%">Catatan Progres (Notes)</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Baris Siswa 1 -->
                            <tr>
                                <td class="px-4 fw-semibold text-muted">1</td>
                                <td><span class="badge bg-light text-dark border">2026001</span></td>
                                <td class="fw-semibold">Andi Pratama</td>
                                <td>
                                    <!-- Group Radio Button Siswa 1 -->
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="kehadiran[1]" id="hadir_1" value="Hadir" checked>
                                            <label class="form-check-label text-success fw-medium small" for="hadir_1">Hadir</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="kehadiran[1]" id="sakit_1" value="Sakit">
                                            <label class="form-check-label text-warning fw-medium small" for="sakit_1">Sakit</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="kehadiran[1]" id="izin_1" value="Izin">
                                            <label class="form-check-label text-info fw-medium small" for="izin_1">Izin</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="kehadiran[1]" id="alpa_1" value="Tidak Hadir">
                                            <label class="form-check-label text-danger fw-medium small" for="alpa_1">Alpa</label>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <input type="text" class="form-control form-control-sm bg-light" name="notes[1]" placeholder="Perkembangan project hari ini...">
                                </td>
                            </tr>

                            <!-- Baris Siswa 2 -->
                            <tr>
                                <td class="px-4 fw-semibold text-muted">2</td>
                                <td><span class="badge bg-light text-dark border">2026002</span></td>
                                <td class="fw-semibold">Budi Santoso</td>
                                <td>
                                    <!-- Group Radio Button Siswa 2 -->
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="kehadiran[2]" id="hadir_2" value="Hadir" checked>
                                            <label class="form-check-label text-success fw-medium small" for="hadir_2">Hadir</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="kehadiran[2]" id="sakit_2" value="Sakit">
                                            <label class="form-check-label text-warning fw-medium small" for="sakit_2">Sakit</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="kehadiran[2]" id="izin_2" value="Izin">
                                            <label class="form-check-label text-info fw-medium small" for="izin_2">Izin</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="kehadiran[2]" id="alpa_2" value="Tidak Hadir">
                                            <label class="form-check-label text-danger fw-medium small" for="alpa_2">Alpa</label>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-2">
                                    <input type="text" class="form-control form-control-sm bg-light" name="notes[2]" placeholder="Perkembangan project hari ini...">
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Tombol Submit -->
                <div class="card-footer bg-white text-end py-3 px-4 border-0 border-top">
                    <button type="submit" class="btn btn-primary fw-semibold px-4">Simpan Jurnal & Absensi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TARIK ABSEN MURID (Letakkan di bawah) -->
<div class="modal fade" id="modalTarikAbsenGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white border-0">
                <h6 class="modal-title fw-bold">Tarik Rekap Absensi Murid</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="/guru/export-absensi" method="GET">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Periode</label>
                        <select class="form-select mb-3" name="jenis_periode">
                            <option value="mingguan">Per Minggu</option>
                            <option value="bulanan">Per Bulan</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Dari Tanggal</label>
                            <input type="date" class="form-control" name="tgl_mulai" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Sampai Tanggal</label>
                            <input type="date" class="form-control" name="tgl_akhir" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 d-flex gap-2">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <!-- Tombol Submit Excel -->
                    <button type="submit" name="format" value="excel" class="btn btn-success fw-semibold">
                        Download Excel
                    </button>
                    <!-- Tombol Submit PDF -->
                    <button type="submit" name="format" value="pdf" class="btn btn-danger fw-semibold">
                        Download PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- SCRIPT TANGGAL -->
<script>
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    };
    const formattedDate = now.toLocaleDateString('id-ID', options);

    document.getElementById('current-date').innerText = formattedDate;
    document.getElementById('tgl-absen').innerText = formattedDate;
</script>
@endsection