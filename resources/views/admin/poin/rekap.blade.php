@extends('layouts.app')
@section('content')

<style>
:root {
    --gold: #FFC300;
    --gold-soft: #FFD60A;
    --dark: #000814;
    --dark-soft: #001D3D;
    --light: #FFFFFF;
}

/* BUTTON */
.btn-dark {
    background: var(--dark-soft);
    color: #FFFFFF;
    border-radius: 8px;
    font-weight: 600;
    transition: .25s;
}

.btn-dark:hover {
    background: var(--gold-soft);
    color: var(--dark);
}

/* TABLE */
.table th {
    background: var(--gold);
    color: var(--dark);
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .4px;
}

.table tbody tr:hover {
    background: rgba(255, 214, 10, 0.18);
}
</style>


<div class="fadeIn">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark">Rekap Total Poin Pelanggan</h4>
        <div>
            <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addWalkinModal">
                + Tambah Poin Walk-In
            </button>

            <a href="{{ route('admin.laporan.loyalty.harian') }}" class="btn btn-warning ms-2">
                <i class="bi bi-clock-history"></i> Riwayat Aktivitas Poin
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Email</th>
                        <th>Total Poin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $d)
                        <tr>
                            <td>{{ $d['nama_pelanggan'] }}</td>
                            <td>{{ $d['email'] }}</td>
                            <td class="fw-bold text-success">
                             {{ $d->total_poin }}
                            </td>

                            <td>
                                <a href="{{ route('admin.poin.detail', $d['id_pelanggan']) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-search"></i> Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada pelanggan yang memiliki poin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL WALK-IN TIDAK DIUBAH --}}
@include('admin.poin._modal_walkin')

@endsection
