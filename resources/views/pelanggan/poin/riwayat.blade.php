@extends('layouts.pelanggan')

@section('content')

<h4 class="fw-bold mb-3">Riwayat Poin</h4>

<div class="card p-4 shadow-sm">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
                <th>Perubahan</th>
                <th>Saldo</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $p)
                <tr>
                    <td>{{ $p->tanggal }}</td>
                    <td>{{ $p->deskripsi }}</td>

                    @if($p->jenis === 'tambah')
                        <td class="fw-bold text-success">+{{ $p->poin_perubahan }}</td>
                    @else
                        <td class="fw-bold text-danger">-{{ $p->poin_perubahan }}</td>
                    @endif

                    <td class="fw-bold">{{ $p->poin_total }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        Belum ada riwayat poin.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
