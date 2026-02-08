$hasil = HasilMoora::orderBy('nilai','desc')->get();
<table>
<tr><th>Nama</th><th>Nilai</th></tr>
@foreach($hasil as $h)
<tr>
<td>{{ $h->calon->nama }}</td>
<td>{{ $h->nilai }}</td>
</tr>
@endforeach
</table>
