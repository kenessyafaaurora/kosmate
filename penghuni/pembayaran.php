<script>
  function konfirmasi(id) {
    
    if(confirm("Data pembayaran ini akan dihapus. Lanjutkan?")==true){
      window.location.assign("./?page=hapus-pembayaran&id="+id);
    }
  }
</script>

<?php
$u=$db->get("users",['user'=>$_SESSION['user']]);
$me=$db->get("penghuni",['user_id'=>$u['id']]);
$namabulan=[1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
$namastatus=['belum'=>'Belum bayar','menunggu'=>'Menunggu verifikasi','lunas'=>'Lunas','ditolak'=>'Ditolak'];
$kamar=$db->get("kamar",['id'=>$me['kamar_id']]);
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
                    <h3 class="card-title">Riwayat Pembayaran</h3>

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
<?php
if(empty($kamar)){
  echo"<p class='ringkas'>Kamar kamu belum ditentukan, hubungi pemilik kos.</p>";
}else{
  $harga=number_format($kamar['harga'],0,',','.');
  echo"<p class='ringkas'>Kamar <b>$kamar[nomor_kamar]</b> &middot; tarif <b>Rp $harga</b> per bulan</p>";
}
?>
<a href="./?page=tambah-pembayaran" class="btn btn-primary mb-3">Kirim Bukti Pembayaran</a>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Bulan</th><th>Bukti Transfer</th><th>Status</th><th>Dikirim</th><th>Opsi</th></tr>
<?php

$data=$db->sql("select * from pembayaran where penghuni_id='$me[id]' order by bulan desc, waktu desc");

$a=0;
foreach ($data as $d) {
  $a++;
  $bulan=$namabulan[(int)substr($d['bulan'],5,2)]." ".substr($d['bulan'],0,4);
  $tgl=date('d-m-Y H:i',strtotime($d['waktu']));
  $st=$namastatus[$d['status']];
  $hapus="";
  if($d['status']!='lunas'){
    $hapus="<a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a>";
  }
  echo"<tr><td>$a</td><td>$bulan</td><td><a href='../uploads/bukti/$d[bukti]' target='_blank'>Lihat bukti</a></td>
  <td><span class='lencana lencana-$d[status]'>$st</span></td><td>$tgl</td><td>$hapus</td></tr>";
}

if($a==0){
  echo"<tr><td colspan=6 align=center>Belum ada pembayaran yang dikirim.</td></tr>";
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