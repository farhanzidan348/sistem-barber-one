@extends('layouts.app')

@section('content')
<div class="fadeIn">

    {{-- ================= HEADER ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">
            Detail Poin Pelanggan
            <span class="text-primary">— {{ $pelanggan->nama_pelanggan }}</span>
        </h4>

        <a href="{{ route('admin.poin.rekap') }}"
           class="btn btn-outline-secondary">
            ← Kembali ke Rekap
        </a>
    </div>

    {{-- ================= CARD ================= --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-warning text-center">
                    <tr>
                        <th style="width: 110px;">Jenis</th>
                        <th style="width: 120px;">Sumber</th>
                        <th style="width: 140px;">Perubahan</th>
                        <th style="width: 140px;">Saldo Setelah</th>
                        <th>Deskripsi</th>
                        <th style="width: 140px;">Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($poin as $p)
                        <tr>
                            {{-- JENIS --}}
                            <td class="text-center">
                                <span class="badge
                                    {{ $p->jenis === 'tambah' ? 'bg-success' : 'bg-danger' }}">
                                    {{ strtoupper($p->jenis) }}
                                </span>
                            </td>

                            {{-- SUMBER --}}
                            <td class="text-center">
                                {{ ucfirst($p->sumber) }}
                            </td>

                            {{-- PERUBAHAN --}}
                            <td class="text-center fw-semibold
                                {{ $p->jenis === 'tambah' ? 'text-success' : 'text-danger' }}">
                                {{ $p->jenis === 'tambah' ? '+' : '-' }}
                                {{ abs($p->poin_perubahan) }}
                            </td>

                            {{-- SALDO TOTAL --}}
                            <td class="text-center fw-bold">
                                {{ $p->poin_total }}
                            </td>

                            {{-- DESKRIPSI --}}
                            <td>
                                {{ $p->deskripsi ?? '-' }}
                            </td>

                            {{-- TANGGAL --}}
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}
                                <div class="text-muted small">
                                    {{ $p->jam ? substr($p->jam, 0, 5) : '' }}
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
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
