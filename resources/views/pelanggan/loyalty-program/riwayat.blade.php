@extends('layouts.pelanggan')

@section('content')

<div class="container py-5">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">🧾 Riwayat Penukaran Reward</h4>
            <p class="text-muted mb-0">
                Daftar reward yang pernah kamu tukarkan menggunakan poin
            </p>
        </div>

        <a href="{{ route('pelanggan.loyalty-program.index') }}"
           class="btn btn-outline-secondary rounded-pill px-4">
            ← Kembali
        </a>
    </div>

    {{-- ================= EMPTY STATE ================= --}}
    @if($riwayat->isEmpty())
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-gift text-muted" style="font-size:48px;"></i>
                </div>
                <h6 class="fw-bold mb-1">Belum ada penukaran reward</h6>
                <p class="text-muted mb-0">
                    Tukarkan poinmu untuk mendapatkan reward menarik 🎁
                </p>
            </div>
        </div>
    @else

    {{-- ================= TABLE RIWAYAT ================= --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#f8f9fa">
                    <tr class="text-uppercase small text-muted">
                        <th class="ps-4">Reward</th>
                        <th>Poin</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach($riwayat as $r)
                        <tr>
                            {{-- REWARD --}}
                            <td class="ps-4">
                                <div class="fw-semibold">
                                    {{ $r->program->nama_program ?? 'Reward' }}
                                </div>
                                <div class="small text-muted">
                                    {{ $r->deskripsi }}
                                </div>
                            </td>

                            {{-- POIN --}}
                            <td class="fw-bold text-danger">
                                -{{ $r->poin_perubahan }}
                            </td>

                            {{-- TANGGAL --}}
                            <td>
                                {{ \Carbon\Carbon::parse($r->tanggal)->format('d M Y') }}
                                <div class="small text-muted">
                                    {{ substr($r->jam, 0, 5) }}
                                </div>
                            </td>

                            {{-- STATUS (🔥 SINKRON OTOMATIS) --}}
                            <td>
                                <span class="badge bg-{{ $r->status_badge }} rounded-pill px-3">
                                    {{ $r->status_label }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="text-end pe-4">
                                <a href="{{ route('pelanggan.loyalty-program.result', $r->id_transaksi) }}"
                                   class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>
    </div>

    @endif

</div>

@endsection
