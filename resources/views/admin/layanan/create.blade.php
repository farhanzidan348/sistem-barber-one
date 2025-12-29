@extends('layouts.app')
@section('content')

<style>
/* =========================================================
CREATE LAYANAN — MODERN ADMIN FORM (SYNC PALETTE)
========================================================= */

.layanan-form-wrapper{
    max-width:900px;
    margin:0 auto;
    padding-bottom:80px;
}

/* HEADER */
.form-header{
    margin-bottom:28px;
}
.form-header h4{
    font-weight:800;
    margin-bottom:4px;
    color:#000814;
}
.form-header small{
    color:#6c757d;
}

/* CARD */
.form-card{
    background:#FFFFFF;
    border-radius:22px;
    box-shadow:0 10px 28px rgba(0,0,0,.08);
    padding:28px 32px;
}

/* LABEL */
.form-label{
    font-weight:600;
    font-size:14px;
    color:#000814;
}

/* INPUT */
.form-control,
.form-select,
textarea{
    border-radius:12px;
    padding:11px 14px;
    font-size:14px;
    border:1px solid #e5e7eb;
    transition:.2s ease;
}

.form-control:focus,
.form-select:focus,
textarea:focus{
    box-shadow:0 0 0 .2rem rgba(255, 195, 0, .35);
    border-color:#FFC300;
}

/* HELPER */
.form-helper{
    font-size:13px;
    color:#6c757d;
    margin-top:4px;
}

/* ACTION BUTTON */
.btn-save{
    background:#003566;
    color:#FFFFFF;
    font-weight:600;
    border-radius:14px;
    padding:10px 26px;
    transition:.25s ease;
}
.btn-save:hover{
    background:#FFD60A;
    color:#000814;
    transform:translateY(-1px);
}

.btn-cancel{
    border-radius:14px;
    padding:10px 22px;
    font-weight:600;
    color:#000814;
}
</style>


<div class="layanan-form-wrapper">

    {{-- ================= HEADER ================= --}}
    <div class="form-header">
        <h4>Tambah Layanan</h4>
        <small>Tambahkan layanan baru yang tersedia di Barber One</small>
    </div>

    {{-- ================= FORM CARD ================= --}}
    <div class="form-card">

        <form action="{{ route('admin.layanan.store') }}" method="POST">
            @csrf

            {{-- NAMA LAYANAN --}}
            <div class="mb-4">
                <label class="form-label">Nama Layanan</label>
                <input type="text"
                       name="nama_layanan"
                       class="form-control"
                       placeholder="Contoh: Haircut Premium"
                       required>
            </div>

            {{-- DESKRIPSI --}}
            <div class="mb-4">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi"
                          rows="3"
                          class="form-control"
                          placeholder="Deskripsi singkat layanan (opsional)"></textarea>
                <div class="form-helper">
                    Opsional — tampil sebagai informasi tambahan untuk admin
                </div>
            </div>

            {{-- GRID --}}
            <div class="row">

                {{-- HARGA --}}
                <div class="col-md-4 mb-4">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number"
                           name="harga"
                           class="form-control"
                           placeholder="40000"
                           required>
                </div>

                {{-- DURASI --}}
                <div class="col-md-4 mb-4">
                    <label class="form-label">Durasi (menit)</label>
                    <input type="number"
                           name="durasi"
                           class="form-control"
                           placeholder="30"
                           required>
                    <div class="form-helper">
                        Digunakan untuk estimasi selesai reservasi
                    </div>
                </div>

                {{-- POIN --}}
                <div class="col-md-4 mb-4">
                    <label class="form-label">Poin Didapat</label>
                    <input type="number"
                           name="poin_didapat"
                           class="form-control"
                           placeholder="5"
                           required>
                    <div class="form-helper">
                        Poin yang diterima pelanggan
                    </div>
                </div>

            </div>

            {{-- ACTION --}}
            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('admin.layanan.index') }}"
                   class="btn btn-outline-secondary btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    <i class="bi bi-save"></i> Simpan Layanan
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
