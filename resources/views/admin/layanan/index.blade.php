@extends('layouts.app')
@section('content')

<style>
/* =========================================================
LAYANAN — FINAL MODERN ADMIN UI (SYNC PALETTE)
========================================================= */

/* WRAPPER */
.layanan-wrapper{
    max-width:1200px;
    margin:0 auto;
    padding-bottom:80px;
}

/* HEADER */
.layanan-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
}
.layanan-header h4{
    font-weight:800;
    margin:0;
    color:#000814;
}
.layanan-header small{
    color:#6c757d;
}

/* BUTTON */
.btn-add{
    background:#003566;
    color:#ffffff;
    font-weight:600;
    border-radius:14px;
    padding:10px 18px;
    transition:.25s ease;
}
.btn-add:hover{
    background:#FFD60A;
    color:#000814;
    transform:translateY(-1px);
}

/* CARD */
.card-layanan{
    background:#FFFFFF;
    border-radius:20px;
    border:none;
    box-shadow:0 10px 28px rgba(0,0,0,.08);
    padding:24px 26px;
}

/* TABLE */
.table-layanan{
    font-size:.95rem;
}
.table-layanan thead th{
    background:#FFC300;
    color:#000814;
    font-weight:700;
    text-transform:uppercase;
    font-size:13px;
    letter-spacing:.5px;
    border:none;
}
.table-layanan tbody tr{
    transition:.2s;
}
.table-layanan tbody tr:hover{
    background:rgba(255, 214, 10, 0.18);
}
.table-layanan td{
    vertical-align:middle;
}

/* BADGE */
.badge-duration{
    background:rgba(255, 195, 0, .25);
    color:#000814;
    padding:6px 10px;
    border-radius:10px;
    font-weight:600;
    font-size:13px;
}

.badge-point{
    background:rgba(0, 53, 102, .15);
    color:#003566;
    padding:6px 10px;
    border-radius:10px;
    font-weight:700;
    font-size:13px;
}

/* ACTION */
.action-btn{
    border-radius:10px;
    padding:6px 10px;
    font-size:14px;
}
</style>

<div class="layanan-wrapper">

    {{-- ================= HEADER ================= --}}
    <div class="layanan-header">
        <div>
            <h4>Kelola Layanan</h4>
            <small>Daftar layanan yang tersedia di Barber One</small>
        </div>

        <a href="{{ route('admin.layanan.create') }}" class="btn-add">
            <i class="bi bi-plus-circle"></i> Tambah Layanan
        </a>
    </div>

    {{-- ================= ALERT ================= --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- ================= TABLE ================= --}}
    <div class="card-layanan">
        <div class="table-responsive">
            <table class="table table-borderless table-layanan align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Layanan</th>
                        <th>Deskripsi</th>
                        <th width="160">Harga</th>
                        <th width="120">Durasi</th>
                        <th width="140">Poin</th>
                        <th width="120" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($layanan as $l)
                    <tr>
                        <td class="fw-semibold">
                            {{ $l->nama_layanan }}
                        </td>

                        <td class="text-muted">
                            {{ $l->deskripsi ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($l->harga,0,',','.') }}
                        </td>

                        <td>
                            <span class="badge-duration">
                                {{ $l->durasi }} menit
                            </span>
                        </td>

                        <td>
                            <span class="badge-point">
                                {{ $l->poin_didapat }} poin
                            </span>
                        </td>

                        <td class="text-center">
                            <a href="{{ route('admin.layanan.edit',$l->id_layanan) }}"
                               class="btn btn-warning btn-sm action-btn"
                               title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('admin.layanan.destroy',$l->id_layanan) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm action-btn"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada layanan tersedia.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
