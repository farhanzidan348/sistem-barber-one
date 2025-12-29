{{-- ================= MODAL TAMBAH POIN WALK-IN ================= --}}
<div class="modal fade" id="addWalkinModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('admin.poin.walkin') }}" method="POST" class="modal-content">
            @csrf

            {{-- HEADER --}}
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-dark">
                    Tambah Poin Walk-In
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            {{-- BODY --}}
            <div class="modal-body">
                <div class="alert alert-warning small">
                    Digunakan untuk pelanggan <b>datang langsung (walk-in)</b> tanpa reservasi.
                    <br>
                    Poin hanya dapat diberikan <b>1× per layanan per hari</b>.
                </div>

                {{-- PILIH PELANGGAN --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pelanggan</label>
                    <select name="id_pelanggan" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($data as $d)
                            <option value="{{ $d->id_pelanggan }}">
                                {{ $d->nama_pelanggan }} ({{ $d->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PILIH LAYANAN --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Layanan</label>
                    <select name="id_layanan" class="form-select" required>
                        <option value="">-- Pilih Layanan --</option>
                        @foreach(\App\Models\Layanan::orderBy('nama_layanan')->get() as $l)
                            <option value="{{ $l->id_layanan }}">
                                {{ $l->nama_layanan }} (+{{ $l->poin_didapat }} poin)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Batal
                </button>
                <button type="submit" class="btn btn-dark">
                    Simpan Poin
                </button>
            </div>
        </form>
    </div>
</div>
{{-- ================= END MODAL ================= --}}
