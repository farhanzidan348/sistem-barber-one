@extends('layouts.app')
@section('content')

<style>
/* =========================================================
PROGRAM LOYALTY — MODERN ADMIN UI (SYNC PALETTE)
========================================================= */

.loyalty-wrapper{
    max-width:1200px;
    margin:0 auto;
    padding-bottom:80px;
}

/* HEADER */
.loyalty-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:26px;
}
.loyalty-header h4{
    font-weight:800;
    margin-bottom:4px;
    color:#000814;
}
.loyalty-header small{
    color:#6c757d;
}

/* BUTTON */
.btn-add{
    background:#FFC300;
    color:#000814;
    font-weight:700;
    border-radius:14px;
    padding:10px 22px;
    transition:.25s;
    box-shadow:0 6px 14px rgba(0,0,0,.12);
}
.btn-add:hover{
    background:#FFD60A;
    transform:translateY(-2px);
}

/* CARD */
.card-loyalty{
    background:#FFFFFF;
    border-radius:22px;
    box-shadow:0 10px 28px rgba(0,0,0,.08);
}

/* TABLE */
.table thead th{
    background:#FFC300 !important;
    color:#000814;
    font-weight:800;
    text-transform:uppercase;
    font-size:13px;
    letter-spacing:.4px;
}
.table tbody tr{
    transition:.2s;
}
.table tbody tr:hover{
    background:rgba(255, 214, 10, .18);
}

/* ACTION */
.btn-action{
    border-radius:10px;
    padding:6px 10px;
}

/* MODAL */
.modal-content{
    border-radius:20px;
    border:none;
    box-shadow:0 14px 36px rgba(0,0,0,.18);
}
.modal-header{
    border-bottom:none;
}
.modal-title{
    font-weight:700;
}
.modal-footer{
    border-top:none;
}

/* FORM */
.form-label{
    font-weight:600;
    font-size:14px;
    color:#000814;
}
.form-control,
textarea{
    border-radius:12px;
    padding:11px 14px;
}
.form-control:focus,
textarea:focus{
    border-color:#FFC300;
    box-shadow:0 0 0 .2rem rgba(255, 195, 0, .35);
}
</style>

<div class="loyalty-wrapper">

    {{-- ================= HEADER ================= --}}
    <div class="loyalty-header">
        <div>
            <h4>Program Loyalty</h4>
            <small>Kelola reward dan penukaran poin pelanggan</small>
        </div>

        <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus-circle"></i> Tambah Program
        </button>
    </div>

    {{-- ================= ALERT ================= --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- ================= TABLE ================= --}}
    <div class="card-loyalty">
        <div class="card-body p-4">

            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Program</th>
                        <th class="text-center">Syarat Poin</th>
                        <th>Reward</th>
                        <th>Deskripsi</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                @forelse($programs as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->nama_program }}</td>
                        <td class="text-center fw-bold">
                            {{ number_format($p->syarat_poin) }}
                        </td>
                        <td>{{ $p->reward }}</td>
                        <td class="text-muted">
                            {{ $p->deskripsi ?? '-' }}
                        </td>
                        <td class="text-center">

                            <button class="btn btn-warning btn-sm btn-action"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $p->id_program }}">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <form action="{{ route('admin.loyalty.destroy', $p->id_program) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus program ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm btn-action">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                        </td>
                    </tr>

                    {{-- ================= EDIT MODAL ================= --}}
                    <div class="modal fade" id="editModal{{ $p->id_program }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <form action="{{ route('admin.loyalty.update', $p->id_program) }}" method="POST">
                                    @csrf @method('PUT')

                                    <div class="modal-header bg-warning">
                                        <h5 class="modal-title text-dark">
                                            Edit Program Loyalty
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label">Nama Program</label>
                                            <input type="text" name="nama_program"
                                                   class="form-control"
                                                   value="{{ $p->nama_program }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Syarat Poin</label>
                                            <input type="number" name="syarat_poin"
                                                   class="form-control"
                                                   value="{{ $p->syarat_poin }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Reward</label>
                                            <input type="text" name="reward"
                                                   class="form-control"
                                                   value="{{ $p->reward }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Deskripsi</label>
                                            <textarea name="deskripsi"
                                                      rows="3"
                                                      class="form-control">{{ $p->deskripsi }}</textarea>
                                        </div>
                                    </div>

                                    <div class="modal-footer px-4 pb-4">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Batal
                                        </button>
                                        <button type="submit" class="btn btn-dark">
                                            Simpan Perubahan
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada program loyalty.
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>

        </div>
    </div>

</div>

{{-- ================= ADD MODAL ================= --}}
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('admin.loyalty.store') }}" method="POST">
                @csrf

                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">
                        Tambah Program Loyalty
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Program</label>
                        <input type="text" name="nama_program" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Syarat Poin</label>
                        <input type="number" name="syarat_poin" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Reward</label>
                        <input type="text" name="reward" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control"></textarea>
                    </div>
                </div>

                <div class="modal-footer px-4 pb-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-dark">
                        Simpan Program
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
