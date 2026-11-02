@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

{{-- Sapaan & Tanggal --}}
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h5 class="fw-bold mb-0">Selamat datang, {{ auth()->user()->name }}! 👋</h5>
        <p class="text-muted small mb-0" id="currentDate"></p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button class="btn btn-primary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="bi bi-plus-circle me-1"></i>Tambah Kelas
        </button>
        <button class="btn btn-outline-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
            <i class="bi bi-person-plus me-1"></i>Tambah Guru
        </button>
        <button class="btn btn-outline-secondary btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#modalExport">
            <i class="bi bi-file-earmark-arrow-down me-1"></i>Export Rekap
        </button>
    </div>
</div>

{{-- Statistik Card --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card h-100" style="border-left: 4px solid #4f46e5;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:#eef2ff;font-size:1.4rem;">
                    <i class="bi bi-book-fill text-primary"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Total Kelas Aktif</p>
                    <h4 class="fw-bold mb-0">{{ $kelasList->count() }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100" style="border-left: 4px solid #16a34a;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:#f0fdf4;font-size:1.4rem;">
                    <i class="bi bi-person-badge-fill text-success"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Total Guru</p>
                    <h4 class="fw-bold mb-0">{{ $totalGuru }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100" style="border-left: 4px solid #d97706;">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:48px;height:48px;background:#fffbeb;font-size:1.4rem;">
                    <i class="bi bi-people-fill text-warning"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Total Siswa Terdaftar</p>
                    <h4 class="fw-bold mb-0">{{ $totalSiswa }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Daftar Kelas --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-collection me-2 text-primary"></i>Daftar Kelas Aktif</h6>
    </div>
    <div class="card-body p-0">
        @if($kelasList->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size:2rem;"></i>
                <p class="mt-2">Belum ada kelas. Klik <strong>"Tambah Kelas"</strong> untuk membuat kelas pertama.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">Nama Kelas</th>
                            <th class="py-3">Guru Pengajar</th>
                            <th class="py-3 text-center">Jumlah Siswa</th>
                            <th class="py-3">Deskripsi</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kelasList as $kelas)
                        <tr>
                            <td class="px-4 fw-semibold">{{ $kelas->nama_kelas }}</td>
                            <td>
                                @if($kelas->guru)
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($kelas->guru->name) }}&background=c7d2fe&color=4f46e5&bold=true&rounded=true"
                                             class="avatar-sm" alt="">
                                        <div>
                                            <div class="fw-medium small">{{ $kelas->guru->name }}</div>
                                            <small class="text-muted">{{ $kelas->guru->email }}</small>
                                        </div>
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-1">
                                    {{ $kelas->siswa_count }} Siswa
                                </span>
                            </td>
                            <td class="text-muted small" style="max-width:200px">
                                {{ Str::limit($kelas->deskripsi, 60) ?? '-' }}
                            </td>
                            <td class="px-4 text-end">
                                <button class="btn btn-sm btn-outline-primary me-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalInputSiswa"
                                        data-kelas-id="{{ $kelas->id }}"
                                        data-kelas-nama="{{ $kelas->nama_kelas }}">
                                    <i class="bi bi-person-plus"></i> Siswa
                                </button>
                                <button class="btn btn-sm btn-outline-warning me-1"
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
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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

{{-- Daftar Guru --}}
<div class="card mt-4">
    <div class="card-header">
        <h6 class="fw-bold mb-0"><i class="bi bi-people me-2 text-success"></i>Daftar Akun Guru</h6>
    </div>
    <div class="card-body p-0">
        @if(!\App\Models\User::where('role','guru')->exists())
            <div class="text-center py-4 text-muted small">Belum ada akun guru.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">Guru</th>
                            <th class="py-3">Username</th>
                            <th class="py-3">Email</th>
                            <th class="py-3">No. WA</th>
                            <th class="py-3">Kelas Diajar</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\User::where('role','guru')->with('kelas')->get() as $guru)
                        <tr>
                            <td class="px-4">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($guru->name) }}&background=c7d2fe&color=4f46e5&bold=true&rounded=true"
                                         class="avatar-sm" alt="">
                                    <span class="fw-semibold small">{{ $guru->name }}</span>
                                </div>
                            </td>
                            <td class="small text-muted">{{ $guru->username }}</td>
                            <td class="small">{{ $guru->email }}</td>
                            <td class="small text-muted">{{ $guru->no_hp ?? '-' }}</td>
                            <td>
                                @foreach($guru->kelas as $k)
                                    <span class="badge bg-light text-dark border me-1">{{ $k->nama_kelas }}</span>
                                @endforeach
                                @if($guru->kelas->isEmpty())
                                    <span class="text-muted small fst-italic">—</span>
                                @endif
                            </td>
                            <td class="px-4 text-end">
                                <form action="{{ route('admin.guru.destroy', $guru) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus akun guru {{ $guru->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#4f46e5">
                <h6 class="modal-title text-white fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Kelas Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kelas" class="form-control" required placeholder="Contoh: Game Development">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Guru Penanggung Jawab <span class="text-danger">*</span></label>
                        <select name="guru_id" class="form-select" required>
                            <option value="">— Pilih Guru —</option>
                            @foreach($guruList as $g)
                                <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Deskripsi Kelas</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi singkat tentang kelas ini..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Kelas</button>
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
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-warning">
                <h6 class="modal-title fw-bold"><i class="bi bi-pencil me-2"></i>Edit Kelas</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditKelas" action="" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kelas" id="editNamaKelas" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Guru Penanggung Jawab <span class="text-danger">*</span></label>
                        <select name="guru_id" id="editGuruId" class="form-select" required>
                            @foreach($guruList as $g)
                                <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Deskripsi Kelas</label>
                        <textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-semibold">Simpan Perubahan</button>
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
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Input Siswa Massal</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.siswa.massal') }}" method="POST">
                @csrf
                <input type="hidden" name="kelas_id" id="inputSiswaKelasId">
                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Mendaftarkan siswa ke kelas: <strong id="inputSiswaKelasNama"></strong>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Daftar NIM Siswa <span class="text-danger">*</span></label>
                        <textarea name="nim_list" class="form-control font-monospace" rows="5" required
                                  placeholder="SKL2026001, SKL2026002, SKL2026003&#10;(pisahkan dengan koma)"></textarea>
                        <small class="text-muted">Masukkan kumpulan NIM yang dipisahkan dengan <code>,</code> (koma). Jika NIM belum terdaftar, akan otomatis dibuat.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white fw-semibold">Daftarkan Siswa</button>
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
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-person-plus me-2"></i>Buat Akun Guru Baru</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.guru.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Nama lengkap guru">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" class="form-control" required placeholder="username_guru">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">No. WhatsApp</label>
                            <input type="text" name="no_hp" class="form-control" placeholder="0812...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required placeholder="nama@skillo.id">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success fw-semibold">Buat Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tanggal dinamis
    document.getElementById('currentDate').textContent =
        new Date().toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' });

    // Isi modal Input Siswa
    document.getElementById('modalInputSiswa').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('inputSiswaKelasId').value   = btn.dataset.kelasId;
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
