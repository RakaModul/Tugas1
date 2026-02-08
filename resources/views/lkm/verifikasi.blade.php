@extends('layouts.app')
@section('content')
<h4>Verifikasi Dokumen LKM</h4>
<a href="{{ route('lkm.kriteria') }}" class="btn btn-outline-primary mb-2">Master Kriteria</a>
<table class="table table-striped bg-white">
    <tr><th>Nama</th><th>Status</th><th>Aksi</th></tr>
    @foreach($calon as $c)
    <tr>
        <td>{{ $c->nama }}</td><td>{{ $c->status_pengajuan }}</td>
        <td>
            <form method="POST" action="{{ route('lkm.verifikasi.update',$c) }}">@csrf
                <input type="hidden" name="valid" value="1"><button class="btn btn-sm btn-success">Verifikasi</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
<form method="POST" action="{{ route('lkm.moora.run') }}" class="row g-2">@csrf
    <div class="col-md-6"><input class="form-control" type="number" name="prodi_id" placeholder="ID Prodi"></div>
    <div class="col-md-3"><button class="btn btn-dark">Jalankan MOORA</button></div>
</form>
@endsection
