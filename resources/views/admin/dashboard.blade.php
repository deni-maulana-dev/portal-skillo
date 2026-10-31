@extends('layouts.app')

@section('content')
<!-- HEADER -->
<header class="bg-white shadow-sm py-3 mb-4">
    <div class="container-fluid px-4">
        <div class="row align-items-center">

            <!-- Kiri: Sapaan & Tanggal Saja -->
            <div class="col-4 text-start">
                <h6 class="fw-bold mb-1">Hallo, {{ Auth::user()->name }}</h6>
                <small class="text-muted" id="current-date"></small>
            </div>

            <!-- Tengah: Nama Web -->
            <div class="col-4 text-center">
                <h4 class="fw-bold text-primary mb-0">Skillo Academy</h4>
            </div>

            <!-- Kanan: Akun Sosmed & Logout -->
            <div class="col-4 text-end">
                <div class="dropdown d-inline-block">
                    <!-- Ikon Profil Bundar ala Sosmed -->
                    <a href="#" class="d-block link-dark text-decoration-none" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D6EFD&color=fff&rounded=true&bold=true"
                            alt="Profile" width="45" height="45" class="rounded-circle shadow-sm border">
                    </a>

                    <!-- Menu Dropdown (Rata Kanan) -->
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" aria-labelledby="dropdownUser">
                        <li>
                            <div class="dropdown-item-text text-muted small">Masuk sebagai <br><strong class="text-dark">{{ Auth::user()->username }}</strong></div>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item py-2" href="#" data-bs-toggle="modal" data-bs-target="#modalDataDiri">
                                Data Diri</a></li>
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

    <!-- Bagian Tombol Aksi -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Kelas & Murid</h5>
        <div>
            <button class="btn btn-outline-primary me-2 fw-semibold">Manajemen Guru</button>

            <!-- MODAL DATA DIRI / PROFIL -->
            <div class="modal fade" id="modalDataDiri" tabindex="-1" aria-labelledby="modalDataDiriLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content border-0 shadow">

                        <div class="modal-header bg-primary text-white border-0">
                            <h5 class="modal-title fw-bold" id="modalDataDiriLabel">Profil & Pengaturan Akun</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- Form Submit Profil -->
                        <form action="/admin/update-profil" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body p-4">
                                <div class="row">

                                    <!-- Kolom Kiri: Informasi Dasar -->
                                    <div class="col-md-6 border-end pe-md-4">
                                        <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Informasi Dasar</h6>

                                        <div class="d-flex align-items-center mb-4">
                                            <!-- Menampilkan foto avatar yang sedang dipakai -->
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D6EFD&color=fff&rounded=true&bold=true"
                                                alt="Profile" width="60" height="60" class="rounded-circle shadow-sm border me-3">
                                            <div>
                                                <label class="form-label fw-semibold mb-1 small">Ganti Foto (Opsional)</label>
                                                <input class="form-control form-control-sm" type="file" name="foto_profil" accept="image/*">
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Username</label>
                                            <!-- Dibuat readonly (hanya baca) karena username sebaiknya tidak sembarangan diubah -->
                                            <input type="text" class="form-control bg-light" name="username" value="{{ Auth::user()->username }}" readonly>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Email</label>
                                            <input type="email" class="form-control" name="email" placeholder="contoh@email.com" value="{{ Auth::user()->email ?? '' }}">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">No. HP (WhatsApp)</label>
                                            <input type="text" class="form-control" name="no_hp" placeholder="0812xxxxxx" value="{{ Auth::user()->no_hp ?? '' }}">
                                        </div>
                                    </div>

                                    <!-- Kolom Kanan: Keamanan & Password -->
                                    <div class="col-md-6 ps-md-4 mt-4 mt-md-0">
                                        <h6 class="fw-bold mb-3 text-dark border-bottom pb-2">Keamanan Akun</h6>

                                        <div class="alert alert-light border small text-muted mb-4">
                                            <i class="bi bi-info-circle"></i> Kosongkan ketiga kolom di bawah ini jika Anda tidak ingin mengubah kata sandi saat ini.
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Password Lama</label>
                                            <input type="password" class="form-control" name="password_lama" placeholder="Masukkan sandi saat ini">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Password Baru</label>
                                            <input type="password" class="form-control" name="password_baru" placeholder="Minimal 8 karakter">
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                            <input type="password" class="form-control" name="password_baru_confirmation" placeholder="Ulangi sandi baru">
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="modal-footer bg-light border-0">
                                <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <button class="btn btn-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
                + Tambah Kelas</button>
            <button class="btn btn-outline-success me-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTarikAbsenAdmin">
                Laporan Absensi</button>
        </div>
    </div>

    <!-- Contoh Hasil Tampilan Data (Dummy) -->
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-dark mb-1">Kelas Game Development</h5>
                    <p class="text-muted small mb-3">Guru: Budi Santoso</p>

                    <p class="card-text" style="font-size: 0.9rem;">
                        Fokus pada pembuatan game 2D menggunakan platform visual block untuk melatih logika dasar.
                    </p>

                    <hr>
                    <h6 class="fw-semibold" style="font-size: 0.85rem;">Daftar NIM Murid:</h6>
                    <div class="d-flex flex-wrap gap-1 mt-2">
                        <span class="badge bg-light text-dark border">2026001</span>
                        <span class="badge bg-light text-dark border">2026002</span>
                        <span class="badge bg-light text-dark border">2026003</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- MODAL TAMBAH KELAS -->
<div class="modal fade" id="modalTambahKelas" tabindex="-1" aria-labelledby="modalTambahKelasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-primary text-white border-0">
                <h5 class="modal-title fw-bold" id="modalTambahKelasLabel">Tambah Kelas Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Form Submit (enctype wajib untuk upload foto) -->
            <form action="/admin/tambah-kelas" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Kelas</label>
                                <input type="text" class="form-control" name="nama_kelas" placeholder="Cth: Game Development" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Guru Pengajar</label>
                                <select class="form-select" name="guru_id" required>
                                    <option value="" selected disabled>-- Pilih Guru --</option>
                                    <option value="1">Budi Santoso</option>
                                    <option value="2">Siti Aminah</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Upload Foto Guru</label>
                                <input class="form-control" type="file" name="foto_guru" accept="image/*" required>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Penjelasan Kelas</label>
                                <textarea class="form-control" name="penjelasan" rows="3" placeholder="Deskripsi singkat mengenai kelas ini..." required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Daftar NIM Murid</label>
                                <textarea class="form-control" name="daftar_nim" rows="3" placeholder="Masukkan NIM murid, pisahkan dengan koma (cth: 2026001, 2026002)" required></textarea>
                                <div class="form-text small text-muted">Pisahkan setiap NIM dengan tanda koma.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL TARIK LAPORAN ADMIN (Letakkan di bawah) -->
<div class="modal fade" id="modalTarikAbsenAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white border-0">
                <h6 class="modal-title fw-bold">Tarik Laporan Absensi Sistem</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="/admin/export-absensi" method="GET">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jenis Laporan</label>
                        <select class="form-select" name="target_laporan" required>
                            <option value="" selected disabled>-- Pilih Target Data --</option>
                            <option value="guru">Rekap Kehadiran / Aktivitas Guru</option>
                            <option value="murid">Rekap Absensi Murid (Seluruh Kelas)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Periode</label>
                        <select class="form-select" name="jenis_periode">
                            <option value="mingguan">Mingguan</option>
                            <option value="bulanan">Bulanan</option>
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
    // Hanya menampilkan hari, tanggal, bulan, dan tahun
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    };
    document.getElementById('current-date').innerText = now.toLocaleDateString('id-ID', options);
</script>
@endsection