<?php
$namabulan=[1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
$namastatus=['belum'=>'Belum bayar','menunggu'=>'Menunggu verifikasi','lunas'=>'Lunas','ditolak'=>'Ditolak'];
$tbulan=$_POST['tbulan'];
if(empty($tbulan)){
  $tbulan=$_GET['bulan'];
}
if(!preg_match('/^[0-9]{4}-[0-9]{2}$/',$tbulan)){
  $tbulan=date('Y-m');
}
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pembayaran</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pembayaran</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Status Pembayaran per Bulan</h3>

                    <div class="card-tools">
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse"
                        aria-label="Collapse card"
                      >
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
<form method="post" action="#">
<table>
  <tr><td>Bulan</td><td>
    <select name="tbulan" class="form-control">
<?php
for($i=-5;$i<=1;$i++){
  $ts=mktime(0,0,0,date('n')+$i,1,date('Y'));
  $nilai=date('Y-m',$ts);
  $label=$namabulan[(int)date('n',$ts)]." ".date('Y',$ts);
  $pilih="";
  if($nilai==$tbulan){
    $pilih="selected";
  }
  echo"<option value='$nilai' $pilih>$label</option>";
}
?>
    </select>
  </td><td>
    <input type="submit" name="ccari" value="Tampilkan" class="btn btn-success">
  </td></tr>
</table>
</form>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Penghuni</th><th>Kamar</th><th>Tarif</th><th>Status</th><th>Bukti</th><th>Opsi</th></tr>
<?php

$data=$db->sql("select p.id, p.nama, k.nomor_kamar, k.harga from penghuni p
left join kamar k on k.id=p.kamar_id order by p.nama");

$hitung=['belum'=>0,'menunggu'=>0,'lunas'=>0,'ditolak'=>0];
$a=0;
foreach ($data as $d) {
  $a++;
  $byr=$db->sql("select * from pembayaran where penghuni_id='$d[id]' and bulan='$tbulan' order by waktu desc");

  //kalau ada beberapa kiriman, yang dipakai: lunas, lalu menunggu, lalu ditolak
  $pilih=NULL;
  foreach ($byr as $b) {
    if($pilih==NULL){
      $pilih=$b;
    }elseif($b['status']=='lunas'){
      $pilih=$b;
    }elseif($b['status']=='menunggu' && $pilih['status']=='ditolak'){
      $pilih=$b;
    }
  }

  $status='belum';
  $bukti='-';
  $opsi='';
  if($pilih!=NULL){
    $status=$pilih['status'];
    $bukti="<a href='../uploads/bukti/$pilih[bukti]' target='_blank'>Lihat bukti</a>";
    if($status=='menunggu'){
      $opsi="<a href='./?page=verifikasi-pembayaran&id=$pilih[id]&aksi=lunas&bulan=$tbulan' class='btn btn-primary btn-sm' onclick='return confirm(&quot;Tandai pembayaran ini lunas?&quot;)'>Lunaskan</a>
      <a href='./?page=verifikasi-pembayaran&id=$pilih[id]&aksi=ditolak&bulan=$tbulan' class='btn btn-danger btn-sm' onclick='return confirm(&quot;Tolak bukti pembayaran ini?&quot;)'>Tolak</a>";
    }
  }
  $hitung[$status]++;

  $nama=htmlspecialchars($d['nama']);
  $kamar=$d['nomor_kamar'];
  $tarif="-";
  if(empty($kamar)){
    $kamar="-";
  }else{
    $tarif="Rp ".number_format($d['harga'],0,',','.');
  }
  $st=$namastatus[$status];
  echo"<tr><td>$a</td><td>$nama</td><td>$kamar</td><td>$tarif</td>
  <td><span class='lencana lencana-$status'>$st</span></td><td>$bukti</td><td>$opsi</td></tr>";
}

if($a==0){
  echo"<tr><td colspan=7 align=center>Belum ada data penghuni.</td></tr>";
}else{
  echo"<tr><td colspan=7 align=center>
  Lunas: <font color=maroon>$hitung[lunas]</font> &middot;
  Menunggu verifikasi: <font color=maroon>$hitung[menunggu]</font> &middot;
  Ditolak: <font color=maroon>$hitung[ditolak]</font> &middot;
  Belum bayar: <font color=maroon>$hitung[belum]</font></td></tr>";
}

?>
</table>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer"></div>
                  <!-- /.card-footer -->
                </div>
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>