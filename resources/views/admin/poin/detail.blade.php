@extends('layouts.app')
@section('content')

<div class="fadeIn">
    <h4 class="fw-bold mb-3">
        Detail Poin Pelanggan:
        <span class="text-primary">{{ $pelanggan->nama_pelanggan }}</span>
    </h4>

    <a href="{{ route('admin.poin.rekap') }}" class="btn btn-secondary mb-3">
        ← Kembali ke Rekap
    </a>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead class="table-warning">
                    <tr>
                        <th>Jenis</th>
                        <th>Sumber</th>
                        <th>Perubahan Poin</th>
                        <th>Total Setelah</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($poin as $p)
                        <tr>
                            <td>
                                <span class="badge {{ $p->jenis=='tambah'?'bg-success':'bg-danger' }}">
                                    {{ strtoupper($p->jenis) }}
                                </span>
                            </td>
                            <td>{{ ucfirst($p->sumber) }}</td>
                            <td>{{ $p->poin_perubahan }}</td>
                            <td class="fw-bold text-success">{{ $p->poin_total }}</td>
                            <td>{{ $p->deskripsi }}</td>
                            <td>{{ $p->tanggal }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada transaksi poin untuk pelanggan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
