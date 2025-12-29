@extends('layouts.pelanggan')

@section('style')
<style>
.program-card {
    background: #fff;
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 4px 18px rgba(0,0,0,0.10);
}
.btn-gold {
    background: #FFD369;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    font-weight: 600;
}
</style>
@endsection

@section('content')

<div class="container">

    <h2 class="fw-bold mb-4">Program Loyalty</h2>

    <div class="alert alert-warning fw-bold fs-5">
        Total Poin Kamu: {{ auth()->guard('pelanggan')->user()->total_poin }} ⭐
    </div>

    <div class="row g-4">
        @foreach ($programs as $program)
        <div class="col-md-4">
            <div class="program-card">
                <h4 class="fw-bold">{{ $program->nama_program }}</h4>
                <p>{{ $program->deskripsi ?? '-' }}</p>

                <p><strong>Syarat Poin:</strong> {{ $program->syarat_poin }}</p>
                <p><strong>Reward:</strong> {{ $program->reward }}</p>

                <button class="btn-gold w-100"
                        data-bs-toggle="modal"
                        data-bs-target="#konfirmasiModal"
                        data-id="{{ $program->id_program }}"
                        data-nama="{{ $program->nama_program }}"
                        data-poin="{{ $program->syarat_poin }}">
                    Tukar Poin
                </button>
            </div>
        </div>
        @endforeach
    </div>

    <hr class="my-5">

    <h4 class="fw-bold mb-3">Riwayat Penukaran</h4>

    @if ($riwayat->isEmpty())
        <p class="text-muted">Belum ada riwayat penukaran.</p>
    @else
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Keterangan</th>
                    <th>Poin</th>
                    <th>Tanggal</th>
                    <th>Saldo Setelah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($riwayat as $r)
                <tr>
                    <td>{{ $r->deskripsi }}</td>
                    <td class="text-danger fw-bold">-{{ $r->poin_perubahan }}</td>
                    <td>{{ $r->tanggal }}</td>
                    <td class="fw-bold">{{ $r->poin_total }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

{{-- MODAL --}}
<div class="modal fade" id="konfirmasiModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('pelanggan.poin.penukaran.store') }}">
            @csrf
            <input type="hidden" name="id_program" id="modal_id_program">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Penukaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="fw-bold">Tukar poin untuk program:</p>
                    <p id="modal_nama_program" class="text-primary fw-bold fs-5"></p>
                    <p>Poin dipakai: <span id="modal_syarat_poin" class="fw-bold text-danger"></span></p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-gold">Ya, Tukar</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('script')
<script>
const modal = document.getElementById('konfirmasiModal');
modal.addEventListener('show.bs.modal', function (e) {
    const btn = e.relatedTarget;
    document.getElementById('modal_id_program').value = btn.dataset.id;
    document.getElementById('modal_nama_program').innerText = btn.dataset.nama;
    document.getElementById('modal_syarat_poin').innerText = btn.dataset.poin;
});
</script>
@endsection
