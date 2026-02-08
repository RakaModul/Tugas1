public function hitung()
{
  $data = CalonMahasiswa::all();

  foreach($data as $mhs){
    $skor_penghasilan =
      $mhs->penghasilan <= 1000000 ? 4 :
      ($mhs->penghasilan <= 2000000 ? 3 :
      ($mhs->penghasilan <= 3500000 ? 2 : 1));

    $nilai = $skor_penghasilan
           + $mhs->tanggungan
           - ($mhs->tagihan_listrik > 300000 ? 1 : 0);

    HasilMoora::create([
      'calon_id'=>$mhs->id,
      'nilai'=>$nilai
    ]);
  }
}
