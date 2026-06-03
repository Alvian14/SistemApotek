@extends('pages.index')

@section('admin_content')
<div class="container-fluid px-4 py-4">

  {{-- ===== Header ===== --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1" style="color:#1e293b;">Dashboard</h4>
      <span class="text-muted" style="font-size:0.85rem;">
        <i class="lni lni-calendar me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
      </span>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0" style="font-size:0.85rem;">
        <li class="breadcrumb-item"><a href="" class="text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div>

  {{-- ===== Statistik Cards ===== --}}
  <div class="row g-4 mb-4">

    {{-- Total Siswa --}}
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 rounded-4 shadow-sm overflow-hidden h-100">
        <div class="card-body p-0">
          <div class="d-flex align-items-stretch h-100">
            <div class="d-flex align-items-center justify-content-center px-4" style="background:#6366f1;min-width:80px;">
              <i class="lni lni-users text-white" style="font-size:1.8rem;"></i>
            </div>
            <div class="p-4 flex-grow-1">
              <p class="text-muted small mb-1 fw-semibold text-uppercase" style="letter-spacing:.05em;font-size:.72rem;">Total Siswa</p>
              <h3 class="fw-bold mb-0" style="color:#1e293b;">{{ $totalSiswa ?? 0 }}</h3>
              <span class="badge mt-2" style="background:#ede9fe;color:#6366f1;font-size:.75rem;">Semua Kelas</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Kelas 10 --}}
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 rounded-4 shadow-sm overflow-hidden h-100">
        <div class="card-body p-0">
          <div class="d-flex align-items-stretch h-100">
            <div class="d-flex align-items-center justify-content-center px-4" style="background:#10b981;min-width:80px;">
              <i class="lni lni-graduation text-white" style="font-size:1.8rem;"></i>
            </div>
            <div class="p-4 flex-grow-1">
              <p class="text-muted small mb-1 fw-semibold text-uppercase" style="letter-spacing:.05em;font-size:.72rem;">Siswa Kelas 10</p>
              <h3 class="fw-bold mb-0" style="color:#1e293b;">{{ $siswaKelas10 ?? 0 }}</h3>
              <span class="badge mt-2" style="background:#d1fae5;color:#10b981;font-size:.75rem;">Kelas X</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Kelas 11 --}}
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 rounded-4 shadow-sm overflow-hidden h-100">
        <div class="card-body p-0">
          <div class="d-flex align-items-stretch h-100">
            <div class="d-flex align-items-center justify-content-center px-4" style="background:#3b82f6;min-width:80px;">
              <i class="lni lni-graduation text-white" style="font-size:1.8rem;"></i>
            </div>
            <div class="p-4 flex-grow-1">
              <p class="text-muted small mb-1 fw-semibold text-uppercase" style="letter-spacing:.05em;font-size:.72rem;">Siswa Kelas 11</p>
              <h3 class="fw-bold mb-0" style="color:#1e293b;">{{ $siswaKelas11 ?? 0 }}</h3>
              <span class="badge mt-2" style="background:#dbeafe;color:#3b82f6;font-size:.75rem;">Kelas XI</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- Kelas 12 --}}
    <div class="col-xl-3 col-md-6">
      <div class="card border-0 rounded-4 shadow-sm overflow-hidden h-100">
        <div class="card-body p-0">
          <div class="d-flex align-items-stretch h-100">
            <div class="d-flex align-items-center justify-content-center px-4" style="background:#f59e0b;min-width:80px;">
              <i class="lni lni-graduation text-white" style="font-size:1.8rem;"></i>
            </div>
            <div class="p-4 flex-grow-1">
              <p class="text-muted small mb-1 fw-semibold text-uppercase" style="letter-spacing:.05em;font-size:.72rem;">Siswa Kelas 12</p>
              <h3 class="fw-bold mb-0" style="color:#1e293b;">{{ $siswaKelas12 ?? 0 }}</h3>
              <span class="badge mt-2" style="background:#fef3c7;color:#f59e0b;font-size:.75rem;">Kelas XII</span>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>

  {{-- ===== Grafik Absensi + Chart2 ===== --}}

  {{-- ===== Kalender ===== --}}
  <div class="row g-4 mb-4">
    <div class="col-lg-5">
      <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white border-0 px-4 pt-4 pb-0 rounded-top-4">
          <h6 class="fw-bold mb-0" style="color:#1e293b;">
            <i class="lni lni-calendar me-2 text-primary"></i>Kalender
          </h6>
        </div>
        <div class="card-body p-4">
          <div id="calendar-mini"></div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
@endpush

