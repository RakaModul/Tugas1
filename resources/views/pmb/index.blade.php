@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4>Dashboard PMB</h4><a href="{{ route('pmb.calon.create') }}" class="btn btn-primary">Tambah Calon</a></div>
<table class="table table-bordered bg-white">
    <tr><th>Nama</th><th>Prodi</th><th>Status</th><th>Aksi</th></tr>
    @foreach($data as $d)
    <tr>
        <td>{{ $d->nama }}</td><td>{{ $d->prodi->nama }}</td><td>{{ $d->status_pengajuan }}</td>
        <td><form method="POST" action="{{ route('pmb.calon.submit',$d) }}">@csrf<button class="btn btn-sm btn-success">Kirim ke LKM</button></form></td>
    </tr>
    @endforeach
</table>
@endsection
