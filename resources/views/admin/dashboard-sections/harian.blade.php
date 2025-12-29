<div id="data-harian" class="data-section active">
    <h5 class="fw-bold mb-3 text-dark">Reservasi Harian</h5>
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
            @forelse($dataHarian as $r)
                <tr>
                    <td>{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
                    <td>{{ $r->detail->pluck('layanan.nama_layanan')->join(', ') ?? '-' }}</td>
                    <td>{{ $r->tanggal_reservasi }}</td>
                    <td>{{ $r->jam_reservasi }}</td>
                    <td>Rp {{ number_format($r->total_harga, 0, ',', '.') }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($r->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada data hari ini.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="text-end mt-3">
        <a href="{{ route('admin.laporan.reservasi.harian') }}" class="btn btn-report">
            <i class="bi bi-file-earmark-text"></i> Lihat Laporan Harian
        </a>
    </div>
</div>
