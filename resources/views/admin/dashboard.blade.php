@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

{{-- Sapaan & Tanggal --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="skillo-tag">
                <i class="bi bi-mortarboard-fill"></i> Admin Console
            </span>
            <span class="text-secondary small fw-semibold" id="currentDate"></span>
        </div>
        <h2 class="fw-black mb-0 font-monsserat" style="font-size: 1.85rem; letter-spacing: -0.03em;">
            Selamat Datang, {{ auth()->user()->name }}! 👋
        </h2>
        <p class="text-secondary small mb-0 mt-1">Kelola kelas, staf pengajar, dan data siswa Skillo Academy secara terpadu.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-skillo-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="bi bi-plus-circle me-1"></i>Tambah Kelas
        </button>
        <button class="btn btn-skillo-amber" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
            <i class="bi bi-person-plus me-1"></i>Tambah Guru
        </button>
        <button class="btn btn-skillo-outline" data-bs-toggle="modal" data-bs-target="#modalExport">
            <i class="bi bi-file-earmark-arrow-down me-1"></i>Export Rekap
        </button>
    </div>
</div>

{{-- Statistik Card ala Skillo Company Web --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card h-100 p-2">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-2xl d-flex align-items-center justify-content-center shrink-0"
                     style="width:56px; height:56px; background: #fff4f2; border: 1.5px solid #fee2e2; border-radius: 16px;">
                    <i class="bi bi-collection-play-fill fs-3" style="color: var(--skillo-primary);"></i>
                </div>
                <div>
                    <span class="text-uppercase fw-bold text-secondary" style="font-size: 0.72rem; letter-spacing: 0.5px;">Kelas Aktif</span>
                    <h3 class="fw-black mb-0 font-monsserat" style="color: var(--skillo-primary); font-size: 1.85rem;">{{ $kelasList->count() }}</h3>
                    <small class="text-muted" style="font-size: 0.75rem;">Program & Ekstrakurikuler</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100 p-2">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-2xl d-flex align-items-center justify-content-center shrink-0"
                     style="width:56px; height:56px; background: #f0fdf4; border: 1.5px solid #bbf7d0; border-radius: 16px;">
                    <i class="bi bi-person-video3 fs-3" style="color: #059669;"></i>
                </div>
                <div>
                    <span class="text-uppercase fw-bold text-secondary" style="font-size: 0.72rem; letter-spacing: 0.5px;">Guru & Mentor</span>
                    <h3 class="fw-black mb-0 font-monsserat text-success" style="font-size: 1.85rem;">{{ $totalGuru }}</h3>
                    <small class="text-muted" style="font-size: 0.75rem;">Staf Pengajar Terdaftar</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100 p-2">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-2xl d-flex align-items-center justify-content-center shrink-0"
                     style="width:56px; height:56px; background: #fff9e8; border: 1.5px solid #fef3c7; border-radius: 16px;">
                    <i class="bi bi-mortarboard-fill fs-3" style="color: #d97706;"></i>
                </div>
                <div>
                    <span class="text-uppercase fw-bold text-secondary" style="font-size: 0.72rem; letter-spacing: 0.5px;">Total Siswa</span>
                    <h3 class="fw-black mb-0 font-monsserat" style="color: #d97706; font-size: 1.85rem;">{{ $totalSiswa }}</h3>
                    <small class="text-muted" style="font-size: 0.75rem;">Murid Kreator Digital</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Daftar Kelas Aktif --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-black mb-0 font-monsserat" style="font-size: 1.15rem;">
                <i class="bi bi-grid-3x3-gap-fill me-2" style="color: var(--skillo-primary);"></i>Daftar Kelas Aktif
            </h5>
            <small class="text-muted">Master data kelas dan alokasi guru pengampu</small>
        </div>
        <span class="skillo-tag">{{ $kelasList->count() }} Kelas Tersedia</span>
    </div>
    <div class="card-body p-0">
        @if($kelasList->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 text-secondary opacity-50"></i>
                <p class="mt-2 fw-semibold">Belum ada kelas aktif saat ini.</p>
                <button class="btn btn-skillo-primary btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
                    + Buat Kelas Pertama
                </button>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light" style="border-bottom: 2px solid #f1f5f9;">
                        <tr class="text-secondary small fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                            <th class="px-4 py-3">Nama Kelas</th>
                            <th class="py-3">Guru / Mentor</th>
                            <th class="py-3 text-center">Jumlah Siswa</th>
                            <th class="py-3">Deskripsi Program</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kelasList as $kelas)
                        <tr>
                            <td class="px-4">
                                <span class="fw-bold font-monsserat text-dark" style="font-size: 0.95rem;">{{ $kelas->nama_kelas }}</span>
                            </td>
                            <td>
                                @if($kelas->guru)
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($kelas->guru->name) }}&background=fee2e2&color=ee4c37&bold=true&rounded=true"
                                             class="avatar-sm border" alt="">
                                        <div>
                                            <div class="fw-bold text-dark small">{{ $kelas->guru->name }}</div>
                                            <small class="text-muted" style="font-size: 0.75rem;">{{ $kelas->guru->email }}</small>
                                        </div>
                                    </div>
                                @else
                                    <span class="badge rounded-pill bg-light text-muted border fw-semibold">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="skillo-tag-amber">
                                    {{ $kelas->siswa_count }} Siswa
                                </span>
                            </td>
                            <td class="text-secondary small" style="max-width:240px">
                                {{ Str::limit($kelas->deskripsi, 60) ?? '-' }}
                            </td>
                            <td class="px-4 text-end">
                                <button class="btn btn-sm btn-skillo-outline me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalInputSiswa"
                                        data-kelas-id="{{ $kelas->id }}"
                                        data-kelas-nama="{{ $kelas->nama_kelas }}">
                                    <i class="bi bi-person-plus-fill me-1"></i>+ Siswa
                                </button>
                                <button class="btn btn-sm btn-outline-secondary rounded-pill me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditKelas"
                                        data-kelas-id="{{ $kelas->id }}"
                                        data-kelas-nama="{{ $kelas->nama_kelas }}"
                                        data-guru-id="{{ $kelas->guru_id }}"
                                        data-deskripsi="{{ $kelas->deskripsi }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('admin.kelas.destroy', $kelas) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kelas {{ $kelas->nama_kelas }}? Semua data absensi terkait akan ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- Daftar Guru / Mentor --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-black mb-0 font-monsserat" style="font-size: 1.15rem;">
                <i class="bi bi-people-fill me-2" style="color: #059669;"></i>Daftar Akun Guru & Mentor
            </h5>
            <small class="text-muted">Kredensial dan kelas yang diampu oleh staf pengajar</small>
        </div>
        <button class="btn btn-skillo-amber btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
            <i class="bi bi-person-plus me-1"></i>+ Guru Baru
        </button>
    </div>
    <div class="card-body p-0">
        @if(!\App\Models\User::where('role','guru')->exists())
            <div class="text-center py-4 text-muted small fw-semibold">Belum ada akun guru yang terdaftar.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light" style="border-bottom: 2px solid #f1f5f9;">
                        <tr class="text-secondary small fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                            <th class="px-4 py-3">Nama Mentor</th>
                            <th class="py-3">Username</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">WhatsApp</th>
                            <th class="py-3">Kelas Yang Diampu</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\User::where('role','guru')->with('kelas')->get() as $guru)
                        <tr>
                            <td class="px-4">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($guru->name) }}&background=f0fdf4&color=059669&bold=true&rounded=true"
                                         class="avatar-sm border" alt="">
                                    <span class="fw-bold font-monsserat text-dark small">{{ $guru->name }}</span>
                                </div>
                            </td>
                            <td class="small text-muted font-monospace">{{ $guru->username }}</td>
                            <td class="small fw-medium text-dark">{{ $guru->email }}</td>
                            <td class="small text-muted">{{ $guru->no_hp ?? '-' }}</td>
                            <td>
                                @foreach($guru->kelas as $k)
                                    <span class="badge rounded-pill bg-light text-dark border me-1 px-2.5 py-1 fw-semibold">{{ $k->nama_kelas }}</span>
                                @endforeach
                                @if($guru->kelas->isEmpty())
                                    <span class="text-muted small fst-italic">Belum mengampu kelas</span>
                                @endif
                            </td>
                            <td class="px-4 text-end">
                                <form action="{{ route('admin.guru.destroy', $guru) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus akun guru {{ $guru->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL: Tambah Kelas --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalTambahKelas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: var(--skillo-dark);">
                <h6 class="modal-title fw-bold font-monsserat mb-0"><i class="bi bi-plus-circle me-2" style="color: var(--skillo-primary);"></i>Tambah Kelas Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kelas" class="form-control rounded-3" required placeholder="Contoh: Game Development Unity">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Guru / Mentor Pengampu <span class="text-danger">*</span></label>
                        <select name="guru_id" class="form-select rounded-3" required>
                            <option value="">— Pilih Guru Pengampu —</option>
                            @foreach($guruList as $g)
                                <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control rounded-3" rows="3" placeholder="Jelaskan fokus kurikulum atau materi kelas ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-skillo-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-skillo-primary">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL: Edit Kelas --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalEditKelas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: var(--skillo-dark);">
                <h6 class="modal-title fw-bold font-monsserat mb-0"><i class="bi bi-pencil-square me-2 text-warning"></i>Edit Data Kelas</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditKelas" action="" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kelas" id="editNamaKelas" class="form-control rounded-3" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Guru / Mentor Pengampu <span class="text-danger">*</span></label>
                        <select name="guru_id" id="editGuruId" class="form-select rounded-3" required>
                            @foreach($guruList as $g)
                                <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Deskripsi Kelas</label>
                        <textarea name="deskripsi" id="editDeskripsi" class="form-control rounded-3" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-skillo-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-skillo-dark">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL: Input Siswa Massal --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalInputSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: var(--skillo-dark);">
                <h6 class="modal-title fw-bold font-monsserat mb-0"><i class="bi bi-people-fill me-2 text-info"></i>Pendaftaran Siswa Massal</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.siswa.massal') }}" method="POST">
                @csrf
                <input type="hidden" name="kelas_id" id="inputSiswaKelasId">
                <div class="modal-body p-4">
                    <div class="p-3 mb-3 rounded-3" style="background: #f1faff; border: 1px solid #bae6fd;">
                        <span class="text-secondary small fw-bold d-block">Mendaftarkan Siswa ke Kelas:</span>
                        <span class="fw-black font-monsserat fs-6" style="color: #0369a1;" id="inputSiswaKelasNama"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Daftar Nomor Induk Siswa (NIM) <span class="text-danger">*</span></label>
                        <textarea name="nim_list" class="form-control font-monospace rounded-3" rows="5" required
                                  placeholder="SKL2026001, SKL2026002, SKL2026003&#10;(pisahkan dengan tanda koma)"></textarea>
                        <small class="text-muted d-block mt-2">
                            <i class="bi bi-info-circle me-1"></i>Masukkan kumpulan NIM yang dipisahkan tanda koma (<code>,</code>). Sistem akan otomatis membuatkan profil siswa jika NIM baru terdaftar.
                        </small>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-skillo-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-skillo-primary">Daftarkan Siswa Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- MODAL: Tambah Guru --}}
{{-- ============================================================ --}}
<div class="modal fade" id="modalTambahGuru" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" style="background: var(--skillo-dark);">
                <h6 class="modal-title fw-bold font-monsserat mb-0"><i class="bi bi-person-badge-fill me-2 text-warning"></i>Buat Akun Guru / Mentor</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.guru.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Nama Lengkap Mentor <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3" required placeholder="Contoh: Muhammad Darussalam">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small text-secondary">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control rounded-3" required placeholder="darussalam_mentor">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small text-secondary">Nomor WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control rounded-3" placeholder="0857...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control rounded-3" required placeholder="mentor@skillo.id">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-secondary">Password Awal <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control rounded-3" required placeholder="Minimal 6 karakter">
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-skillo-outline" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-skillo-amber">Buat Akun Mentor</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tanggal dinamis format Indonesia
    document.getElementById('currentDate').textContent =
        new Date().toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' });

    // Isi modal Input Siswa
    document.getElementById('modalInputSiswa').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('inputSiswaKelasId').value = btn.dataset.kelasId;
        document.getElementById('inputSiswaKelasNama').textContent = btn.dataset.kelasNama;
    });

    // Isi modal Edit Kelas
    document.getElementById('modalEditKelas').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        const form = document.getElementById('formEditKelas');
        form.action = '/admin/kelas/' + btn.dataset.kelasId;
        document.getElementById('editNamaKelas').value = btn.dataset.kelasNama;
        document.getElementById('editGuruId').value   = btn.dataset.guruId;
        document.getElementById('editDeskripsi').value = btn.dataset.deskripsi;
    });
</script>
@endpush
