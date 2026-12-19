<script>
  function konfirmasi(id) {
    
    if(confirm("Apakah data akan dihapus")==true){
      window.location.assign("./?page=hapus-kas&id="+id);
    }
  }
</script>

<?php
$tjenis=$_POST['tjenis'];
$r=$db->sql("select jenis, sum(jumlah) as total from kas group by jenis");
$tmasuk=0;
$tkeluar=0;
foreach ($r as $x) {
  if($x['jenis']=='masuk'){
    $tmasuk=$x['total'];
  }else{
    $tkeluar=$x['total'];
  }
}
$saldo=$tmasuk-$tkeluar;
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Kas Bersama</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kas Bersama</li>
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
                    <h3 class="card-title">Catatan Kas Bersama</h3>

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
<div class="row">
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-biru">
                  <div class="card-body">
                    <div class="angka"><?='Rp '.number_format($tmasuk,0,',','.');?></div>
                    <div class="teks">Total Pemasukan</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-jingga">
                  <div class="card-body">
                    <div class="angka"><?='Rp '.number_format($tkeluar,0,',','.');?></div>
                    <div class="teks">Total Pengeluaran</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-utama">
                  <div class="card-body">
                    <div class="angka"><?='Rp '.number_format($saldo,0,',','.');?></div>
                    <div class="teks">Saldo Kas</div>
                  </div>
                </div>
              </div>
</div>
<form method="post" action="#">
<table>
  <tr><td><a href="./?page=tambah-kas" class="btn btn-primary">Tambah</a></td><td>
    <select name="tjenis" class="form-control">
      <option value="">Semua catatan</option>
      <option value="masuk" <?php if($tjenis=='masuk'){echo'selected';} ?>>Pemasukan</option>
      <option value="keluar" <?php if($tjenis=='keluar'){echo'selected';} ?>>Pengeluaran</option>
    </select>
  </td><td>
    <input type="submit" name="ccari" value="Tampilkan" class="btn btn-success">
  </td></tr>
</table>
</form>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Tanggal</th><th>Keterangan</th><th>Pemasukan</th><th>Pengeluaran</th><th>Opsi</th></tr>
<?php

$sql="select * from kas";
if(in_array($tjenis,['masuk','keluar'])){
  $sql=$sql." where jenis='$tjenis'";
}
$data=$db->sql($sql." order by tanggal desc, id desc");

$a=0;
foreach ($data as $d) {
  $a++;
  $tgl=date('d-m-Y',strtotime($d['tanggal']));
  $ket=htmlspecialchars($d['keterangan']);
  $jumlah="Rp ".number_format($d['jumlah'],0,',','.');
  $masuk="-";
  $keluar="-";
  if($d['jenis']=='masuk'){
    $masuk=$jumlah;
  }else{
    $keluar=$jumlah;
  }
  echo"<tr><td>$a</td><td>$tgl</td><td>$ket</td><td>$masuk</td><td>$keluar</td><td>
  <a href='./?page=tambah-kas&id=$d[id]' class='btn btn-warning btn-sm'>Edit</a>
  <a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a></td></tr>";
}

if($a==0){
  echo"<tr><td colspan=6 align=center>Belum ada catatan kas.</td></tr>";
}else{
  echo"<tr><td colspan=6 align=center>
  Ditemukan <font color=maroon>$a</font> catatan.</td></tr>";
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