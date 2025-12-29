<table class="table table-hover align-middle">
  <thead class="table-warning text-dark">
    <tr><th>Nama Pelanggan</th><th>Layanan</th><th>Tanggal/Jam</th><th>Total</th><th>Status</th></tr>
  </thead>
  <tbody>
    @forelse($data as $r)
      <tr>
        <td>{{ $r->pelanggan->nama_pelanggan ?? '-' }}</td>
        <td>{{ $r->detail->pluck('layanan.nama_layanan')->join(', ') ?? '-' }}</td>
        <td>{{ $r->tanggal_reservasi }} {{ $r->jam_reservasi ?? '' }}</td>
        <td>Rp {{ number_format($r->total_harga,0,',','.') }}</td>
        <td><span class="badge bg-secondary">{{ ucfirst($r->status) }}</span></td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
  </tbody>
</table>
