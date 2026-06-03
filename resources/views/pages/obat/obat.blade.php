@extends('pages.index')

@section('admin_content')

{{-- ========== Custom Styles ========== --}}
<style>
  /* ---- Page Header ---- */
  .page-hero {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 50%, #06b6d4 100%);
    border-radius: 16px;
    padding: 28px 32px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(59, 130, 246, 0.30);
  }
  .page-hero::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: rgba(255,255,255,0.08);
  }
  .page-hero::after {
    content: '';
    position: absolute;
    bottom: -60px; right: 80px;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: rgba(255,255,255,0.05);
  }
  .page-hero h4 {
    color: #fff;
    font-size: 1.6rem;
    font-weight: 700;
    margin-bottom: 4px;
    position: relative; z-index: 1;
  }
  .page-hero p {
    color: rgba(255,255,255,0.78);
    font-size: 0.88rem;
    margin: 0;
    position: relative; z-index: 1;
  }
  .page-hero .hero-icon {
    width: 56px; height: 56px;
    border-radius: 14px;
    background: rgba(255,255,255,0.18);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.6rem;
    color: #fff;
    margin-right: 18px;
    flex-shrink: 0;
    position: relative; z-index: 1;
    backdrop-filter: blur(4px);
  }
  .breadcrumb-item a { color: rgba(255,255,255,0.75); text-decoration: none; }
  .breadcrumb-item a:hover { color: #fff; }
  .breadcrumb-item.active { color: rgba(255,255,255,0.55); }
  .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.45); }

  /* ---- Stat Cards ---- */
  .stat-card {
    border-radius: 14px;
    border: none;
    padding: 22px 24px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    transition: transform 0.22s ease, box-shadow 0.22s ease;
  }
  .stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(0,0,0,0.13); }
  .stat-card .stat-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
  }
  .stat-card .stat-value { font-size: 1.75rem; font-weight: 700; line-height: 1; }
  .stat-card .stat-label { font-size: 0.8rem; font-weight: 500; opacity: 0.7; margin-top: 4px; }
  .stat-card .stat-badge {
    position: absolute; top: 16px; right: 16px;
    font-size: 0.7rem; padding: 3px 8px; border-radius: 20px; font-weight: 600;
  }

  /* ---- Main Card ---- */
  .main-card {
    border-radius: 16px;
    border: 1px solid #e8edf5;
    box-shadow: 0 2px 20px rgba(0,0,0,0.06);
    overflow: hidden;
  }
  .main-card .card-header-custom {
    background: linear-gradient(135deg, #f8faff 0%, #eef2ff 100%);
    border-bottom: 1px solid #e0e7ff;
    padding: 20px 28px;
  }
  .main-card .card-header-custom h6 {
    font-size: 1rem; font-weight: 700; color: #1e293b; margin: 0;
  }
  .main-card .card-body { padding: 24px 28px; }

  /* ---- Btn Add ---- */
  .btn-add-supplier {
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    border: none;
    border-radius: 10px;
    color: #fff;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 9px 20px;
    display: flex; align-items: center; gap: 8px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 14px rgba(59,130,246,0.35);
  }
  .btn-add-supplier:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59,130,246,0.45);
    color: #fff;
  }
  .btn-add-supplier i { font-size: 0.9rem; }

  /* ---- Table ---- */
  #tableSupplier thead tr th {
    background: #f1f5fb;
    color: #475569;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #e2e8f0;
    padding: 12px 16px;
    white-space: nowrap;
  }
  #tableSupplier tbody tr {
    transition: background 0.15s;
  }
  #tableSupplier tbody tr:hover { background: #f0f6ff !important; }
  #tableSupplier tbody td {
    padding: 13px 16px;
    vertical-align: middle;
    font-size: 0.88rem;
    color: #334155;
    border-bottom: 1px solid #f1f5f9;
  }
  .kode-badge {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    padding: 3px 10px;
    font-size: 0.78rem;
    font-weight: 600;
    font-family: 'Courier New', monospace;
    letter-spacing: 0.3px;
  }
  .nama-cell { font-weight: 600; color: #1e293b; }
  .kota-pill {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
    border-radius: 20px;
    padding: 3px 12px;
    font-size: 0.78rem;
    font-weight: 600;
  }
  .no-hp-cell { color: #64748b; font-size: 0.85rem; }

  /* ---- Action Buttons ---- */
  .btn-action {
    width: 32px; height: 32px;
    border-radius: 8px;
    border: none;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.78rem;
    cursor: pointer;
    transition: all 0.2s ease;
    margin: 0 2px;
  }
  .btn-edit {
    background: #eff6ff; color: #2563eb;
    border: 1px solid #bfdbfe;
  }
  .btn-edit:hover { background: #2563eb; color: #fff; box-shadow: 0 3px 10px rgba(37,99,235,0.35); transform: scale(1.08); }
  .btn-hapus {
    background: #fff1f2; color: #dc2626;
    border: 1px solid #fecaca;
  }
  .btn-hapus:hover { background: #dc2626; color: #fff; box-shadow: 0 3px 10px rgba(220,38,38,0.35); transform: scale(1.08); }
  .btn-tambah {
    background: rgba(255,255,255,0.2); color: #fff;
    border: 1px solid rgba(255,255,255,0.4);
    backdrop-filter: blur(4px);
  }
  .btn-tambah:hover { background: #fff; color: #1e40af; box-shadow: 0 3px 12px rgba(255,255,255,0.4); transform: scale(1.08); }

  /* ---- Avatar ---- */
  .avatar-cell {
    width: 36px; height: 36px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 0.85rem;
    color: #fff;
    flex-shrink: 0;
    margin-right: 10px;
  }
  .avatar-colors { background: linear-gradient(135deg, #3b82f6, #6366f1); }

  /* ---- Modal Styling ---- */
  .modal-content {
    border-radius: 18px;
    border: none;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    overflow: hidden;
  }
  .modal-header-add {
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    padding: 20px 24px;
    border: none;
  }
  .modal-header-add .modal-title { color: #fff; font-weight: 700; font-size: 1rem; }
  .modal-header-add .btn-close { filter: brightness(0) invert(1); opacity: 0.8; }

  .modal-header-edit {
    background: linear-gradient(135deg, #0369a1, #0ea5e9);
    padding: 20px 24px;
    border: none;
  }
  .modal-header-edit .modal-title { color: #fff; font-weight: 700; font-size: 1rem; }
  .modal-header-edit .btn-close { filter: brightness(0) invert(1); opacity: 0.8; }

  .modal-header-delete {
    background: linear-gradient(135deg, #9f1239, #e11d48);
    padding: 20px 24px;
    border: none;
  }
  .modal-header-delete .modal-title { color: #fff; font-weight: 700; font-size: 1rem; }
  .modal-header-delete .btn-close { filter: brightness(0) invert(1); opacity: 0.8; }

  .modal-body { padding: 24px; }
  .modal-footer { padding: 16px 24px; border-top: 1px solid #f1f5f9; background: #f8fafc; }

  /* Form fields */
  .form-label-custom {
    font-size: 0.82rem; font-weight: 600; color: #475569; margin-bottom: 6px;
  }
  .form-control-custom {
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.88rem;
    color: #1e293b;
    background: #f8fafc;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .form-control-custom:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
    background: #fff;
    outline: none;
  }
  .form-control-custom.is-invalid { border-color: #ef4444; }
  .form-section-title {
    font-size: 0.75rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1px; color: #94a3b8; margin: 4px 0 14px;
  }

  /* Btn modal */
  .btn-modal-save {
    background: linear-gradient(135deg, #1e40af, #3b82f6);
    border: none; color: #fff; font-weight: 600; font-size: 0.85rem;
    padding: 9px 22px; border-radius: 10px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(59,130,246,0.3);
  }
  .btn-modal-save:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(59,130,246,0.4); color: #fff; }

  .btn-modal-update {
    background: linear-gradient(135deg, #0369a1, #0ea5e9);
    border: none; color: #fff; font-weight: 600; font-size: 0.85rem;
    padding: 9px 22px; border-radius: 10px;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(14,165,233,0.3);
  }
  .btn-modal-update:hover { transform: translateY(-1px); color: #fff; }

  .btn-modal-delete {
    background: linear-gradient(135deg, #9f1239, #e11d48);
    border: none; color: #fff; font-weight: 600; font-size: 0.85rem;
    padding: 9px 22px; border-radius: 10px;
    transition: all 0.2s ease;
  }
  .btn-modal-delete:hover { transform: translateY(-1px); color: #fff; }

  .btn-modal-cancel {
    background: #f1f5f9; border: 1.5px solid #e2e8f0; color: #64748b;
    font-weight: 600; font-size: 0.85rem;
    padding: 9px 20px; border-radius: 10px;
    transition: all 0.2s;
  }
  .btn-modal-cancel:hover { background: #e2e8f0; color: #334155; }

  /* Delete modal icon */
  .delete-icon-wrap {
    width: 72px; height: 72px; border-radius: 50%;
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
    border: 3px solid #fecaca;
  }
  .delete-icon-wrap i { font-size: 1.8rem; color: #dc2626; }

  /* Empty State */
  .empty-state {
    text-align: center; padding: 48px 24px; color: #94a3b8;
  }
  .empty-state i { font-size: 3rem; margin-bottom: 12px; opacity: 0.4; }
  .empty-state p { font-size: 0.9rem; margin: 0; }
</style>

<div class="container-fluid px-4 py-4">

  {{-- ===== Page Hero Header ===== --}}
  <div class="page-hero d-flex align-items-center justify-content-between mb-4">
    <div class="d-flex align-items-center">
      <div class="hero-icon">
        <i class="fas fa-truck"></i>
      </div>
      <div>
        <h4 class="mb-1">Data Obat</h4>
        <p>Kelola seluruh data obat di Apotek Lawang Medika</p>
        <nav aria-label="breadcrumb" class="mt-1">
          <ol class="breadcrumb mb-0" style="font-size:0.8rem; background:transparent; padding:0;">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><span style="color:rgba(255,255,255,0.6);">Master Data</span></li>
            <li class="breadcrumb-item active">Data Obat</li>
          </ol>
        </nav>
      </div>
    </div>
    <button
      type="button"
      class="btn-action btn-tambah"
      data-bs-toggle="modal"
      data-bs-target="#modalTambahObat"
      title="Tambah Obat">
      <i class="fas fa-plus"></i>
    </button>
  </div>

  {{-- ===== Alert Session ===== --}}
  @if(session('success'))
    <div class="alert d-flex align-items-center gap-3 mb-4"
         style="border-radius:12px; border:1px solid #bbf7d0; background:#f0fdf4; color:#166534; padding:14px 20px;">
      <i class="fas fa-check-circle" style="font-size:1.1rem; flex-shrink:0;"></i>
      <span style="font-size:0.88rem; font-weight:500;">{{ session('success') }}</span>
      <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
  @endif
  @if(session('error'))
    <div class="alert d-flex align-items-center gap-3 mb-4"
         style="border-radius:12px; border:1px solid #fecaca; background:#fff1f2; color:#b91c1c; padding:14px 20px;">
      <i class="fas fa-exclamation-circle" style="font-size:1.1rem; flex-shrink:0;"></i>
      <span style="font-size:0.88rem; font-weight:500;">{{ session('error') }}</span>
      <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
  @endif

  {{-- ===== Tabel Data Obat ===== --}}
  <div class="main-card">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-2">
        <div style="width:8px;height:8px;border-radius:50%;background:#3b82f6;"></div>
        <h6>Daftar Obat</h6>
      </div>
      <span style="font-size:0.78rem; color:#94a3b8;">
        Total: <strong style="color:#1e293b;">{{ $obat->count() }}</strong> data
      </span>
    </div>
    <div class="card-body" style="padding:24px;">
      <div class="table-responsive">
        <table id="tableObat" class="table">
          <thead>
            <tr>
              <th style="width:50px;">No</th>
              <th>Kode</th>
              <th>Gambar</th>
              <th>Nama Obat</th>
              <th>jenis Obat</th>
              <th>Satuan</th>
              <th>Harga Beli</th>
              <th>Harga Jual</th>
              <th>Stok</th>
              <th>Tanggal Kadaluarsa</th>
              <th style="width:100px; text-align:center;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($obat as $key => $item)
            <tr>
                <td style="font-weight:600; color:#94a3b8; font-size:0.8rem;">
                    {{ $key + 1 }}
                </td>

                <td>
                    <span class="kode-badge">
                        {{ $item->kode_obat }}
                    </span>
                </td>

                <td>
                    @if($item->gambar_obat)
                        <img src="{{ asset('storage/' . $item->gambar_obat) }}"
                            alt="{{ $item->nama_obat }}"
                            width="60"
                            height="60"
                            style="object-fit:cover; border-radius:8px;">
                    @else
                        <div class="avatar-cell avatar-colors">
                            {{ strtoupper(substr($item->nama_obat, 0, 1)) }}
                        </div>
                    @endif
                </td>

                <td>
                    <div class="nama-cell">
                        {{ $item->nama_obat }}
                    </div>
                </td>

                <td>
                    <span class="badge bg-info">
                        {{ $item->jenis_obat }}
                    </span>
                </td>

                <td>
                    {{ $item->satuan }}
                </td>

                <td>
                    Rp {{ number_format($item->harga_beli, 0, ',', '.') }}
                </td>

                <td>
                    Rp {{ number_format($item->harga_jual, 0, ',', '.') }}
                </td>

                <td>
                    @if($item->stok <= 10)
                        <span class="badge bg-danger">
                            {{ $item->stok }}
                        </span>
                    @elseif($item->stok <= 30)
                        <span class="badge bg-warning text-dark">
                            {{ $item->stok }}
                        </span>
                    @else
                        <span class="badge bg-success">
                            {{ $item->stok }}
                        </span>
                    @endif
                </td>
                <td>
                    {{ \Carbon\Carbon::parse($item->tanggal_kadaluarsa)->translatedFormat('d M Y') }}
                </td>

                <td style="text-align:center;">
                    <button
                        class="btn-action btn-edit"
                        data-bs-toggle="modal"
                        data-bs-target="#editObat{{ $item->id }}"
                        title="Edit Obat">
                        <i class="fas fa-pencil-alt"></i>
                    </button>

                    <button
                        class="btn-action btn-hapus"
                        data-bs-toggle="modal"
                        data-bs-target="#hapusObat{{ $item->id }}"
                        title="Hapus Obat">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="11">
                    <div class="empty-state">
                        <i class="fas fa-capsules d-block"></i>
                        <p>Belum ada data obat terdaftar</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- =============================================
     MODAL TAMBAH SUPPLIER
     ============================================= --}}
<!-- Modal Tambah Obat -->
<div class="modal fade" id="modalTambahObat" tabindex="-1" aria-labelledby="modalTambahObatLabel">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header modal-header-add">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-capsules" style="color:#fff;font-size:0.85rem;"></i>
                    </div>
                    <h5 class="modal-title" id="modalTambahObatLabel">
                        Tambah Data Obat
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">

                    <p class="form-section-title">
                        Informasi Obat
                    </p>

                    <div class="row g-3">

                        <!-- Kode Obat -->
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Kode Obat <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="kode_obat"
                                class="form-control form-control-custom"
                                placeholder="Cth : OBT-001"
                                required>
                        </div>

                        <!-- Nama Obat -->
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Nama Obat <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="nama_obat"
                                class="form-control form-control-custom"
                                placeholder="Masukkan nama obat"
                                required>
                        </div>

                        <!-- Gambar -->
                        <div class="col-12">
                            <label class="form-label-custom">
                                Gambar Obat
                            </label>
                            <input
                                type="file"
                                name="gambar_obat"
                                class="form-control form-control-custom"
                                accept="image/*">
                        </div>

                        <!-- Jenis -->
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Jenis Obat <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="jenis_obat"
                                class="form-control form-control-custom"
                                placeholder="Tablet / Sirup / Kapsul"
                                required>
                        </div>

                        <!-- Satuan -->
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Satuan <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="satuan"
                                class="form-control form-control-custom"
                                placeholder="Box / Strip / Botol"
                                required>
                        </div>

                        <!-- Harga Beli -->
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Harga Beli <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                name="harga_beli"
                                class="form-control form-control-custom"
                                placeholder="0"
                                required>
                        </div>

                        <!-- Harga Jual -->
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Harga Jual <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                name="harga_jual"
                                class="form-control form-control-custom"
                                placeholder="0"
                                required>
                        </div>

                        <!-- Stok -->
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                name="stok"
                                class="form-control form-control-custom"
                                placeholder="0"
                                required>
                        </div>

                        <!-- Kadaluarsa -->
                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Tanggal Kadaluarsa <span class="text-danger">*</span>
                            </label>
                            <input
                                type="date"
                                name="tanggal_kadaluarsa"
                                class="form-control form-control-custom"
                                required>
                        </div>

                        <!-- Supplier -->
                        <div class="col-12">
                            <label class="form-label-custom">
                                Supplier <span class="text-danger">*</span>
                            </label>

                            <select
                                name="supplier_id"
                                class="form-select form-control-custom"
                                required>

                                <option value="">
                                    -- Pilih Supplier --
                                </option>

                                @foreach($supplier as $sup)
                                    <option value="{{ $sup->id }}">
                                        {{ $sup->nama_supplier }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-modal-cancel"
                        data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        Batal
                    </button>

                    <button
                        type="submit"
                        class="btn-modal-save">
                        <i class="fas fa-save me-1"></i>
                        Simpan Data
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

{{-- =============================================
     MODAL EDIT & HAPUS (foreach)
     ============================================= --}}
@foreach($obat as $item)

{{-- Modal Edit Obat --}}
<div class="modal fade" id="editObat{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header modal-header-edit">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-capsules" style="color:#fff;font-size:0.85rem;"></i>
                    </div>
                    <h5 class="modal-title">Edit Data Obat</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('obat.update', $item->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">

                    <p class="form-section-title">Informasi Obat</p>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Kode Obat <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="kode_obat"
                                   class="form-control form-control-custom"
                                   value="{{ $item->kode_obat }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Nama Obat <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="nama_obat"
                                   class="form-control form-control-custom"
                                   value="{{ $item->nama_obat }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Jenis Obat <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="jenis_obat"
                                   class="form-control form-control-custom"
                                   value="{{ $item->jenis_obat }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Satuan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="satuan"
                                   class="form-control form-control-custom"
                                   value="{{ $item->satuan }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Harga Beli <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   name="harga_beli"
                                   class="form-control form-control-custom"
                                   value="{{ $item->harga_beli }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Harga Jual <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   name="harga_jual"
                                   class="form-control form-control-custom"
                                   value="{{ $item->harga_jual }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   name="stok"
                                   class="form-control form-control-custom"
                                   value="{{ $item->stok }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Tanggal Kadaluarsa <span class="text-danger">*</span>
                            </label>
                            <input type="date"
                                   name="tanggal_kadaluarsa"
                                   class="form-control form-control-custom"
                                   value="{{ \Carbon\Carbon::parse($item->tanggal_kadaluarsa)->format('Y-m-d') }}"
                                   required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Supplier <span class="text-danger">*</span>
                            </label>

                            <select name="supplier_id"
                                    class="form-select form-control-custom"
                                    required>

                                @foreach($supplier as $sup)
                                    <option value="{{ $sup->id }}"
                                        {{ $item->supplier_id == $sup->id ? 'selected' : '' }}>
                                        {{ $sup->nama_supplier }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label-custom">
                                Gambar Obat
                            </label>

                            <input type="file"
                                   name="gambar_obat"
                                   class="form-control form-control-custom">

                            @if($item->gambar_obat)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/'.$item->gambar_obat) }}"
                                         width="100"
                                         class="img-thumbnail">
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn-modal-cancel"
                            data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>
                        Batal
                    </button>

                    <button type="submit"
                            class="btn-modal-update">
                        <i class="fas fa-save me-1"></i>
                        Update Data
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

{{-- Modal Hapus Obat --}}
<div class="modal fade" id="hapusObat{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header modal-header-delete">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:32px;height:32px;border-radius:8px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-exclamation-triangle" style="color:#fff;font-size:0.85rem;"></i>
                    </div>
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center py-4">

                <div class="delete-icon-wrap">
                    <i class="fas fa-trash-alt"></i>
                </div>

                <h5 style="font-weight:700; color:#1e293b; margin-bottom:8px;">
                    Hapus Data Obat?
                </h5>

                <p style="font-size:0.88rem; color:#64748b; margin-bottom:6px;">
                    Data obat
                    <strong style="color:#1e293b;">
                        {{ $item->nama_obat }}
                    </strong>

                    (<span style="font-family:monospace; color:#3b82f6;">
                        {{ $item->kode_obat }}
                    </span>)

                    akan dihapus secara permanen.
                </p>

                @if($item->gambar_obat)
                    <div class="mt-3 mb-2">
                        <img src="{{ asset('storage/'.$item->gambar_obat) }}"
                             width="100"
                             class="img-thumbnail"
                             style="border-radius:12px;">
                    </div>
                @endif

                <div style="background:#fff7ed; border:1px solid #fed7aa; border-radius:8px; padding:10px 14px; display:inline-block; margin-top:6px;">
                    <span style="font-size:0.78rem; color:#c2410c;">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        Tindakan ini tidak dapat dibatalkan.
                    </span>
                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn-modal-cancel"
                        data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>
                    Batal
                </button>

                <form action="{{ route('obat.destroy', $item->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn-modal-delete">
                        <i class="fas fa-trash-alt me-1"></i>
                        Ya, Hapus
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function() {
    $('#tableObat').DataTable({
      pageLength: 10,
      lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
      language: {
        url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
      },
      columnDefs: [
        { orderable: false, targets: -1 }
      ],
      dom: '<"d-flex justify-content-between align-items-center mb-3"lf>rtip'
    });

    // Auto-dismiss alerts
    setTimeout(function() {
      $('.alert').fadeOut('slow');
    }, 4000);
  });
</script>
@endpush

