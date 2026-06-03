@extends('pages.index')

@section('admin_content')
<div class="container-fluid px-4 py-4">

  {{-- ===== Header ===== --}}
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 class="fw-bold mb-1" style="color:#1e293b;">Data Apoteker</h4>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0" style="font-size:0.85rem;">
        <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}" class="text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item active">Data Apoteker</li>
      </ol>
    </nav>
  </div>

  {{-- ===== Tabel Data Apoteker ===== --}}
  <div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h6 class="mb-0">Daftar Apoteker</h6>
      <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahApoteker">
        <i class="fas fa-plus"></i> Tambah Data
      </button>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="tableApoteker" class="table table-striped table-hover">
          <thead class="table-light">
            <tr>
              <th>No</th>
              <th>Kode Apoteker</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No. Telepon</th>
              <th>Kota</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($apoteker as $key => $item)
              <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item->kode_apoteker }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->alamat }}</td>
                <td>{{ $item->no_telepon }}</td>
                <td>{{ $item->kota }}</td>
                <td>
                  <button
                    class="btn btn-sm btn-info text-white"
                    data-bs-toggle="modal"
                    data-bs-target="#editApoteker{{ $item->id }}"
                    title="Edit">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button
                    class="btn btn-sm btn-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#hapusApoteker{{ $item->id }}"
                    title="Hapus">
                    <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Apoteker -->
<div class="modal fade" id="modalTambahApoteker" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Data Apoteker</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="{{ route('apoteker.store') }}" method="POST">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label for="kode_apoteker" class="form-label">Kode Apoteker <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('kode_apoteker') is-invalid @enderror" id="kode_apoteker" name="kode_apoteker" required>
            @error('kode_apoteker')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" required>
            @error('nama')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3" required></textarea>
            @error('alamat')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="no_telepon" class="form-label">No. Telepon <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" id="no_telepon" name="no_telepon" required>
            @error('no_telepon')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="kota" class="form-label">Kota <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('kota') is-invalid @enderror" id="kota" name="kota" required>
            @error('kota')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <hr>
          <h6 class="mb-3">Data Akun Login</h6>
          <div class="mb-3">
            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required>
            @error('email')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="editApoteker{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    Edit Data Apoteker
                </h5>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <form action="{{ route('apoteker.update', $item->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Kode Apoteker</label>
                        <input type="text"
                               name="kode_apoteker"
                               class="form-control"
                               value="{{ $item->kode_apoteker }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="{{ $item->nama }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat"
                                  class="form-control"
                                  rows="3"
                                  required>{{ $item->alamat }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>No Telepon</label>
                        <input type="text"
                               name="no_telepon"
                               class="form-control"
                               value="{{ $item->no_telepon }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Kota</label>
                        <input type="text"
                               name="kota"
                               class="form-control"
                               value="{{ $item->kota }}"
                               required>
                    </div>

                    <hr>

                    <h6>Data Akun Login</h6>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ $item->user->email ?? '' }}"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Password Baru</label>
                        <input type="password"
                               name="password"
                               class="form-control">

                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengubah password
                        </small>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-info text-white">
                        <i class="fas fa-save"></i>
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>


<div class="modal fade" id="hapusApoteker{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    Konfirmasi Hapus
                </h5>
                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>
            </div>

            <div class="modal-body text-center">

                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>

                <h5>Apakah Anda yakin?</h5>

                <p class="mb-0">
                    Data apoteker
                    <strong>{{ $item->nama }}</strong>
                    akan dihapus secara permanen.
                </p>

                <small class="text-muted">
                    Akun login yang terkait juga akan terhapus.
                </small>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Batal
                </button>

                <form action="{{ route('apoteker.destroy', $item->id) }}"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger">
                        <i class="fas fa-trash"></i>
                        Hapus
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function() {
    $('#tableApoteker').DataTable({
      pageLength: 10,
      lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
      language: {
        url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
      }
    });
  });
</script>
@endpush

