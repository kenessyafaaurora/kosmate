<script>
  function konfirmasi(id) {
    
    if(confirm("Apakah data akan dihapus")==true){
      window.location.assign("./?page=hapus-pengaduan&id="+id);
    }
  }
</script>

<?php

$namakat = [
    'fasilitas' => 'Fasilitas Bersama',
    'listrik_air' => 'Listrik / Air',
    'bangunan' => 'Bangunan',
    'internet' => 'Internet',
    'lainnya' => 'Lainnya'
];

$namastatus = [
    'menunggu' => 'Menunggu',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai'
];

$tstatus = $_POST['tstatus'] ?? '';
$tkategori = $_POST['tkategori'] ?? '';

?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pengaduan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaduan</li>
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
                    <h3 class="card-title">Daftar Pengaduan Penghuni</h3>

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
  <tr><td>
    <select name="tstatus" class="form-control">
      <option value="">Semua status</option>
      <option value="menunggu" <?php if($tstatus=='menunggu'){echo'selected';} ?>>Menunggu</option>
      <option value="diproses" <?php if($tstatus=='diproses'){echo'selected';} ?>>Diproses</option>
      <option value="selesai" <?php if($tstatus=='selesai'){echo'selected';} ?>>Selesai</option>
    </select>
  </td><td>
    <select name="tkategori" class="form-control">
      <option value="">Semua kategori</option>
      <option value="fasilitas" <?php if($tkategori=='fasilitas'){echo'selected';} ?>>Fasilitas Bersama</option>
      <option value="listrik_air" <?php if($tkategori=='listrik_air'){echo'selected';} ?>>Listrik / Air</option>
      <option value="bangunan" <?php if($tkategori=='bangunan'){echo'selected';} ?>>Bangunan</option>
      <option value="internet" <?php if($tkategori=='internet'){echo'selected';} ?>>Internet</option>
      <option value="lainnya" <?php if($tkategori=='lainnya'){echo'selected';} ?>>Lainnya</option>
    </select>
  </td><td>
    <input type="submit" name="ccari" value="Tampilkan" class="btn btn-success">
  </td></tr>
</table>
</form>
<?php
$j1=$db->countWhere("pengaduan",['status'=>'menunggu']);
$j2=$db->countWhere("pengaduan",['status'=>'diproses']);
$j3=$db->countWhere("pengaduan",['status'=>'selesai']);
echo"<p class='ringkas'>Seluruh pengaduan &mdash; Menunggu: <b>$j1</b> &middot; Diproses: <b>$j2</b> &middot; Selesai: <b>$j3</b></p>";
?>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Tanggal</th><th>Penghuni</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Opsi</th></tr>
<?php

$sql="select a.*, p.nama, k.nomor_kamar from pengaduan a
join penghuni p on p.id=a.penghuni_id
left join kamar k on k.id=p.kamar_id
where 1=1";
if(in_array($tstatus,['menunggu','diproses','selesai'])){
  $sql=$sql." and a.status='$tstatus'";
}
if(in_array($tkategori,['fasilitas','listrik_air','bangunan','internet','lainnya'])){
  $sql=$sql." and a.kategori='$tkategori'";
}
$data=$db->sql($sql." order by a.waktu desc");

$a=0;
foreach ($data as $d) {
  $a++;
  $tgl=date('d-m-Y H:i',strtotime($d['waktu']));
  $nama=htmlspecialchars($d['nama']);
  $kamar=$d['nomor_kamar'];
  if(empty($kamar)){
    $kamar="-";
  }
  $judul=htmlspecialchars($d['judul']);
  $kat=$namakat[$d['kategori']];
  $st=$namastatus[$d['status']];
  echo"<tr><td>$a</td><td>$tgl</td><td>$nama<br><small>Kamar $kamar</small></td><td>$judul</td><td>$kat</td>
  <td><span class='lencana lencana-$d[status]'>$st</span></td><td>
  <a href='./?page=detail-pengaduan&id=$d[id]' class='btn btn-primary btn-sm'>Tanggapi</a>
  <a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a></td></tr>";
}

if($a==0){
  echo"<tr><td colspan=7 align=center>Tidak ada pengaduan yang sesuai.</td></tr>";
}else{
  echo"<tr><td colspan=7 align=center>
  Ditemukan <font color=maroon>$a</font> pengaduan.</td></tr>";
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