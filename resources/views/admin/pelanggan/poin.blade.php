@extends('layouts.app')
@section('content')

<style>
.table th {
    background: #FFC300;      /* Gold utama */
    color: #000814;           /* Dark text */
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .4px;
}
</style>

<div class="fadeIn">
    <h4 class="fw-bold mb-4">
        Detail Poin Pelanggan: {{ $pelanggan->nama_pelanggan }}
    </h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Poin</th>
                        <th>Keterangan</th>
                        <th>Sumber</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $p)
                        <tr>
                            <td>{{ $p->layanan->nama_layanan ?? '-' }}</td>
                            <td>{{ $p->jumlah_poin }}</td>
                            <td>{{ $p->keterangan ?? '-' }}</td>
                            <td>{{ $p->sumber == 'reservasi' ? 'Reservasi' : 'Walk-In' }}</td>
                            <td>{{ $p->tanggal }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data poin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('admin.poin.rekap') }}" class="btn btn-secondary">
            ← Kembali ke Rekap
        </a>
        <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addModal">
            + Tambah Poin Walk-In
        </button>
    </div>
</div>

{{-- Modal Tambah Poin Walk-In --}}
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.poin.walkin') }}" method="POST">
                @csrf
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Tambah Poin Walk-In</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id_pelanggan" value="{{ $pelanggan->id_pelanggan }}">
                    <div class="mb-3">
                        <label>Pilih Layanan</label>
                        <select name="id_layanan" class="form-select" required>
                            @foreach(\App\Models\Layanan::all() as $l)
                                <option value="{{ $l->id_layanan }}">
                                    {{ $l->nama_layanan }} — {{ $l->poin_didapat }} poin
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
