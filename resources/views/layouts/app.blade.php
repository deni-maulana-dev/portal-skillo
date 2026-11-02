<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Staff') — Skillo Academy</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background-color: #f3f4f6; }
        .navbar-brand { font-weight: 800; letter-spacing: .5px; }
        .sidebar { width: 240px; min-height: calc(100vh - 56px); background: #fff; border-right: 1px solid #e5e7eb; }
        .sidebar .nav-link { color: #374151; border-radius: 8px; padding: 10px 16px; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #eef2ff; color: #4f46e5; }
        .sidebar .nav-link i { width: 20px; margin-right: 8px; }
        .content-area { flex: 1; padding: 24px; overflow-x: hidden; }
        .card { border: none; border-radius: 12px; box-shadow: 0 1px 4px rgba(0,0,0,.06); }
        .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; border-radius: 12px 12px 0 0 !important; padding: 1rem 1.25rem; }
        .badge-role { font-size: .65rem; padding: 3px 8px; border-radius: 20px; text-transform: uppercase; letter-spacing: .5px; }
        .status-hadir  { color: #16a34a; font-weight: 600; }
        .status-sakit  { color: #d97706; font-weight: 600; }
        .status-izin   { color: #2563eb; font-weight: 600; }
        .status-alfa   { color: #dc2626; font-weight: 600; }
        .avatar-sm { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        @media (max-width: 767px) { .sidebar { display: none !important; } }
    </style>

    @stack('styles')
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-md navbar-dark bg-primary px-3 sticky-top" style="background: #4f46e5 !important;">
    <a class="navbar-brand text-white" href="{{ route('dashboard') }}">
        <i class="bi bi-mortarboard-fill me-2"></i>SKILLO ACADEMY
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navContent">
        <ul class="navbar-nav ms-auto align-items-center gap-2">
            <!-- Profil dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white" href="#" data-bs-toggle="dropdown">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=818cf8&color=fff&bold=true&rounded=true"
                         class="avatar-sm border border-2 border-white" alt="Avatar">
                    <div class="text-start lh-1">
                        <div class="fw-semibold" style="font-size:.85rem">{{ auth()->user()->name }}</div>
                        <small style="font-size:.7rem;opacity:.8">{{ ucfirst(auth()->user()->role) }}</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2" style="min-width:220px">
                    <li>
                        <div class="dropdown-item-text pb-0">
                            <div class="fw-bold text-dark" style="font-size:.85rem">{{ auth()->user()->name }}</div>
                            <small class="text-muted">{{ auth()->user()->email }}</small>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalProfil">
                            <i class="bi bi-person-gear me-2"></i>Edit Profil
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalPassword">
                            <i class="bi bi-shield-lock me-2"></i>Ganti Password
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger fw-semibold">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

<!-- LAYOUT -->
<div class="d-flex" style="min-height: calc(100vh - 56px)">

    <!-- SIDEBAR -->
    <div class="sidebar p-3">
        <p class="text-muted text-uppercase fw-bold mb-2" style="font-size:.7rem; letter-spacing:1px">Menu</p>
        <ul class="nav flex-column gap-1">
            @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i>Dashboard Admin
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalExport">
                        <i class="bi bi-file-earmark-arrow-down"></i>Rekap & Export
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}" href="{{ route('guru.dashboard') }}">
                        <i class="bi bi-journal-text"></i>Jurnal Harian
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalExport">
                        <i class="bi bi-file-earmark-arrow-down"></i>Export Rekap
                    </a>
                </li>
            @endif
            <li class="nav-item mt-2">
                <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalProfil">
                    <i class="bi bi-person-circle"></i>Profil Saya
                </a>
            </li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content-area">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: Edit Profil -->
<!-- ============================================================ -->
<div class="modal fade" id="modalProfil" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#4f46e5">
                <h6 class="modal-title text-white fw-bold"><i class="bi bi-person-gear me-2"></i>Edit Profil</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf @method('POST')
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=818cf8&color=fff&bold=true&rounded=true&size=80"
                             class="rounded-circle shadow" width="80" height="80" alt="Avatar">
                        <div class="fw-semibold mt-2">{{ auth()->user()->name }}</div>
                        <span class="badge bg-primary-subtle text-primary badge-role">{{ auth()->user()->role }}</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Username</label>
                        <input type="text" class="form-control bg-light" value="{{ auth()->user()->username }}" readonly>
                        <small class="text-muted">Username tidak dapat diubah.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ auth()->user()->email }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nomor WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ auth()->user()->no_hp }}" placeholder="Contoh: 08123456789">
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: Ganti Password -->
<!-- ============================================================ -->
<div class="modal fade" id="modalPassword" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-shield-lock me-2"></i>Ganti Password</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password Lama</label>
                        <input type="password" name="current_password" class="form-control" required placeholder="Masukkan password lama">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Password Baru</label>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password baru">
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark fw-semibold">Perbarui Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- MODAL: Export Rekap -->
<!-- ============================================================ -->
<div class="modal fade" id="modalExport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h6 class="modal-title fw-bold"><i class="bi bi-file-earmark-arrow-down me-2"></i>Tarik Rekap Absensi</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('export') }}" method="GET" id="formExport">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Periode</label>
                        <select class="form-select" name="periode" id="selectPeriode">
                            <option value="mingguan">Per Minggu (Mingguan)</option>
                            <option value="bulanan">Per Bulan (Bulanan)</option>
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Dari Tanggal</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required
                                   value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold small">Sampai Tanggal</label>
                            <input type="date" name="tanggal_akhir" class="form-control" required
                                   value="{{ now()->endOfMonth()->format('Y-m-d') }}">
                        </div>
                    </div>
                    @if(auth()->user()->role === 'admin')
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kelas (Opsional)</label>
                        <select class="form-select" name="kelas_id">
                            <option value="">— Semua Kelas —</option>
                            @foreach(\App\Models\Kelas::orderBy('nama_kelas')->get() as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>
                <div class="modal-footer bg-light border-0 gap-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="format" value="excel" class="btn btn-success fw-semibold">
                        <i class="bi bi-file-earmark-excel me-1"></i>Download Excel
                    </button>
                    <button type="submit" name="format" value="pdf" class="btn btn-danger fw-semibold">
                        <i class="bi bi-file-earmark-pdf me-1"></i>Download PDF
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
