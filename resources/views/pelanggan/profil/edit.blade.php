@extends('layouts.pelanggan')

@section('content')
<div class="card shadow-sm p-4">

    <h4 class="fw-bold mb-3">Edit Profil</h4>

    <form method="POST" action="{{ route('pelanggan.profil.update') }}">
        @csrf

        <label>Nama</label>
        <input type="text" name="nama_pelanggan" class="form-control mb-3" value="{{ $user->nama_pelanggan }}">

        <label>Email</label>
        <input type="email" name="email" class="form-control mb-3" value="{{ $user->email }}">

        <label>No Telp</label>
        <input type="text" name="no_telp" class="form-control mb-3" value="{{ $user->no_telp }}">

        <label>Alamat</label>
        <textarea name="alamat" class="form-control mb-3">{{ $user->alamat }}</textarea>

        <button class="btn btn-dark">Simpan</button>
    </form>

</div>
@endsection
