@extends('layouts.app')
@section('content')

<style>
/* ==============================
   PELANGGAN – CLEAN & CONSISTENT
============================== */

:root {
    --primary: #FFC300;
    --dark: #000814;
    --soft: #f8f9fa;
}

/* HEADER */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.page-header h4 {
    font-weight: 800;
}

/* SEARCH + BUTTON */
.search-box {
    display: flex;
    gap: 12px;
}

.search-box input {
    width: 260px;
    padding: 10px 14px;
    border-radius: 10px;
    border: 1px solid #ddd;
}

.search-box input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 .15rem rgba(255,195,0,.35);
}

.btn-add {
    background: var(--dark);
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    padding: 10px 18px;
}

.btn-add:hover {
    background: var(--primary);
    color: #000;
}

/* TABLE CARD */
.table-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 10px 28px rgba(0,0,0,.08);
    padding: 20px;
}

/* TABLE */
.table thead {
    background: var(--primary);
}

.table thead th {
    font-size: 13px;
    font-weight: 800;
    color: #000;
}

.table tbody tr:hover {
    background: #fff7d6;
}

/* BUTTON ACTION */
.btn-icon {
    border-radius: 10px;
    padding: 6px 10px;
}

/* MODAL */
.modal-content {
    border-radius: 18px;
    border: none;
}

.modal-header {
    background: var(--primary);
}

.modal-title {
    font-weight: 700;
}
</style>

<div class="fadeIn">

    {{-- HEADER --}}
    <div class="page-header">
        <h4>Data Pelanggan</h4>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Cari pelanggan...">

            <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> Tambah Pelanggan
            </button>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="table-card">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. Telp</th>
                    <th>Alamat</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody id="pelangganTable">
                @forelse($pelanggan as $p)
                    <tr>
                        <td>{{ $p->nama_pelanggan }}</td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->no_telp }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td class="d-flex gap-1">

                            <button class="btn btn-warning btn-icon"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal{{ $p->id_pelanggan }}">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <form action="{{ route('admin.pelanggan.destroy', $p->id_pelanggan) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-icon"
                                    onclick="return confirm('Hapus pelanggan ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="editModal{{ $p->id_pelanggan }}">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.pelanggan.update', $p->id_pelanggan) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Pelanggan</h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Nama</label>
                                            <input type="text" name="nama_pelanggan" class="form-control"
                                                value="{{ $p->nama_pelanggan }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Email</label>
                                            <input type="email" name="email" class="form-control"
                                                value="{{ $p->email }}">
                                        </div>

                                        <div class="mb-3">
                                            <label>No. Telp</label>
                                            <input type="text" name="no_telp" class="form-control"
                                                value="{{ $p->no_telp }}">
                                        </div>

                                        <div class="mb-3">
                                            <label>Alamat</label>
                                            <textarea name="alamat" class="form-control">{{ $p->alamat }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label>Password (opsional)</label>
                                            <input type="password" name="password" class="form-control">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button class="btn btn-dark">Simpan</button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>

                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Tidak ada data pelanggan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.pelanggan.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pelanggan</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="nama_pelanggan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>No. Telp</label>
                        <input type="text" name="no_telp" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-dark">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function () {
    const value = this.value.toLowerCase();
    document.querySelectorAll('#pelangganTable tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>

@endsection
