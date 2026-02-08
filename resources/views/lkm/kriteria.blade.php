@extends('layouts.app')
@section('content')
<h4>Master Kriteria & Skor</h4>
@foreach($kriteria as $k)
<div class="card mb-3"><div class="card-body">
    <h6>{{ $k->kode }} - {{ $k->nama }} ({{ $k->tipe }})</h6>
    <ul>@foreach($k->subKriteria as $s)<li>{{ $s->label }} : {{ $s->min_value }} - {{ $s->max_value }} => {{ $s->skor }}</li>@endforeach</ul>
    <form method="POST" action="{{ route('lkm.kriteria.sub.store',$k) }}" class="row g-2">@csrf
        <div class="col"><input class="form-control" name="label" placeholder="Label"></div>
        <div class="col"><input class="form-control" name="min_value" placeholder="Min"></div>
        <div class="col"><input class="form-control" name="max_value" placeholder="Max"></div>
        <div class="col"><input class="form-control" name="skor" placeholder="Skor"></div>
        <div class="col"><button class="btn btn-primary">Tambah</button></div>
    </form>
</div></div>
@endforeach
@endsection
