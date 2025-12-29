@extends('layouts.app')
@section('content')

<div class="container py-4">
    <h4 class="fw-bold mb-4 text-dark">{{ $title }}</h4>

    @if($data->count())
    <table class="table table-hover align-middle">
        <thead class="table-warning text-dark">
            <tr>
                <th>Nama Pelanggan</th>
                <th>Layanan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $r)
            <tr>
                <td>{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
                <td>{{ $r->detail->pluck('layanan.nama_layanan')->join(', ') ?? '-' }}</td>
                <td>{{ $r->tanggal_reservasi }}</td>
                <td>{{ $r->jam_reservasi }}</td>
                <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                <td><span class="badge bg-secondary">{{ ucfirst($r->status) }}</span></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <p class="text-muted text-center my-4">Belum ada data {{ strtolower($periode) }}.</p>
    @endif

    <div class="text-end mt-3">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-dark">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
