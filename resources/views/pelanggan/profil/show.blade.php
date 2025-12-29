@extends('layouts.pelanggan')

@section('content')
<div class="card shadow-sm p-4">

    <h4 class="fw-bold mb-3">Akun Saya</h4>

    <table class="table">
        <tr><th>Nama</th><td>{{ $user->nama_pelanggan }}</td></tr>
        <tr><th>Email</th><td>{{ $user->email }}</td></tr>
        <tr><th>No Telp</th><td>{{ $user->no_telp }}</td></tr>
        <tr><th>Alamat</th><td>{{ $user->alamat }}</td></tr>
    </table>

    <a href="{{ route('pelanggan.profil.edit') }}" class="btn btn-warning mt-3">Edit Profil</a>
    <a href="{{ route('pelanggan.profil.password') }}" class="btn btn-dark mt-3">Ubah Password</a>

</div>
@endsection
