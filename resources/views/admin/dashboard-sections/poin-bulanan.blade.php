<div id="data-poin-bulanan" class="data-section">
    <h5 class="fw-bold mb-3 text-dark">Aktivitas Poin Bulanan</h5>

    <table class="table table-hover align-middle">
        <thead class="table-warning text-dark">
            <tr>
                <th>Nama Pelanggan</th>
                <th>Jenis</th>
                <th>Sumber</th>
                <th>Perubahan Poin</th>
                <th>Total Setelah</th>
                <th>Deskripsi</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataPoinBulanan as $p)
                <tr>
                    <td>{{ $p->pelanggan->nama_pelanggan ?? '-' }}</td>

                    <td>
                        <span class="badge {{ $p->jenis === 'tambah' ? 'bg-success' : 'bg-danger' }}">
                            {{ strtoupper($p->jenis) }}
                        </span>
                    </td>

                    <td>{{ ucfirst($p->sumber) }}</td>

                    <td>{{ $p->poin_perubahan }}</td>
                    <td>{{ $p->poin_total }}</td>
                    <td>{{ $p->deskripsi }}</td>
                    <td>{{ $p->tanggal }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        Belum ada aktivitas poin bulan ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="text-end mt-3">
        <a href="{{ route('admin.laporan.loyalty.bulanan') }}" class="btn btn-report">
            <i class="bi bi-award"></i> Lihat Laporan Poin Bulanan
        </a>
    </div>
</div>
