@extends('layouts.app')
@section('content')

<style>
/* ================================
   POIN REKAP — CONSISTENT STYLE
================================ */

.table th {
    background: #FFC300;        /* Gold utama */
    color: #000814;             /* Dark text */
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .4px;
}

.table tbody tr {
    transition: .2s;
}

.table tbody tr:hover {
    background: rgba(255, 214, 10, 0.18);
}
</style>

<div class="fadeIn">
    <h4 class="fw-bold mb-4">Rekap Total Poin Pelanggan</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Total Poin</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $p)
                        <tr>
                            <td>{{ $p->nama_pelanggan }}</td>
                            <td><strong>{{ $p->total_poin ?? 0 }}</strong></td>
                            <td class="text-center">
                                <a href="{{ route('admin.poin.detail', $p->id_pelanggan) }}" class="btn btn-dark btn-sm">
                                    <i class="bi bi-eye"></i> Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted">Belum ada pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
