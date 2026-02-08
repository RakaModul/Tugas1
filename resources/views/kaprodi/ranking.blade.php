@extends('layouts.app')
@section('content')
<h4>Ranking MOORA Kaprodi</h4>
<p>Kuota: <b>{{ $kuota }}</b> | Diterima: <b>{{ $diterima }}</b></p>
<table class="table table-bordered bg-white">
    <tr><th>Ranking</th><th>Nama</th><th>Yi</th><th>Aksi</th></tr>
    @foreach($rows as $r)
    <tr>
        <td>{{ $r->ranking }}</td><td>{{ $r->calonMahasiswa->nama ?? '-' }}</td><td>{{ number_format($r->nilai_yi,4) }}</td>
        <td><form method="POST" action="{{ route('kaprodi.keputusan.tetapkan',$r) }}">@csrf<button class="btn btn-success btn-sm">Tetapkan</button></form></td>
    </tr>
    @endforeach
</table>
@endsection
