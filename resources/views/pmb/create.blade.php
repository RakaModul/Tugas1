@extends('layouts.app')
@section('content')
<h4>Input Calon Mahasiswa</h4>
<form method="POST" enctype="multipart/form-data" action="{{ route('pmb.calon.store') }}" class="row g-2">@csrf
    <div class="col-md-6"><input class="form-control" name="nama" placeholder="Nama"></div>
    <div class="col-md-6"><input class="form-control" name="nisn" placeholder="NISN"></div>
    <div class="col-md-6"><select class="form-select" name="prodi_id">@foreach($prodi as $p)<option value="{{ $p->id }}">{{ $p->nama }}</option>@endforeach</select></div>
    <div class="col-md-6"><input class="form-control" name="penghasilan_ortu" placeholder="Penghasilan Orang Tua"></div>
    <div class="col-md-6"><input class="form-control" name="tagihan_listrik" placeholder="Tagihan Listrik"></div>
    <div class="col-md-6"><input class="form-control" name="tanggungan_anak" placeholder="Tanggungan Anak"></div>
    <div class="col-md-6"><input class="form-control" name="kondisi_ortu" placeholder="Kondisi Orang Tua"></div>
    @foreach(['surat_rekomendasi','rapor','piagam','kk','foto_rumah','sktm','tagihan_listrik_doc','surat_penghasilan'] as $doc)
    <div class="col-md-6"><label>{{ $doc }}</label><input type="file" class="form-control" name="{{ $doc }}"></div>
    @endforeach
    <div class="col-12"><button class="btn btn-primary">Simpan</button></div>
</form>
@endsection
