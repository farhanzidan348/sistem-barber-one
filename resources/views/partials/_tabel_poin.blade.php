<table class="table table-hover align-middle">
  <thead class="table-warning text-dark">
    <tr><th>Nama Pelanggan</th><th>Program</th><th>Poin</th><th>Tanggal</th><th>Status</th></tr>
  </thead>
  <tbody>
    @forelse($data as $p)
      <tr>
        <td>{{ $p->pelanggan->nama_pelanggan ?? '-' }}</td>
        <td>{{ $p->program->nama_program ?? '-' }}</td>
        <td>{{ $p->jumlah_poin ?? 0 }}</td>
        <td>{{ $p->tanggal_penukaran }}</td>
        <td><span class="badge bg-{{ $p->status == 'disetujui' ? 'success' : ($p->status == 'pending' ? 'warning' : 'danger') }}">{{ ucfirst($p->status) }}</span></td>
      </tr>
    @empty
      <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
    @endforelse
  </tbody>
</table>
