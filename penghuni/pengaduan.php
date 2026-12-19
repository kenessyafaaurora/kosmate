<script>
  function konfirmasi(id) {
    
    if(confirm("Pengaduan ini akan dihapus. Lanjutkan?")==true){
      window.location.assign("./?page=hapus-pengaduan&id="+id);
    }
  }
</script>

<?php
$u=$db->get("users",['user'=>$_SESSION['user']]);
$me=$db->get("penghuni",['user_id'=>$u['id']]);
$namakat=['fasilitas'=>'Fasilitas Bersama','listrik_air'=>'Listrik / Air','bangunan'=>'Bangunan','internet'=>'Internet','lainnya'=>'Lainnya'];
$namastatus=['menunggu'=>'Menunggu','diproses'=>'Diproses','selesai'=>'Selesai'];
$tstatus=$_POST['tstatus'];
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pengaduan Saya</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaduan Saya</li>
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
                    <h3 class="card-title">Riwayat Pengaduan</h3>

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
  <tr><td><a href="./?page=tambah-pengaduan" class="btn btn-primary">Buat Pengaduan</a></td><td>
    <select name="tstatus" class="form-control">
      <option value="">Semua status</option>
      <option value="menunggu" <?php if($tstatus=='menunggu'){echo'selected';} ?>>Menunggu</option>
      <option value="diproses" <?php if($tstatus=='diproses'){echo'selected';} ?>>Diproses</option>
      <option value="selesai" <?php if($tstatus=='selesai'){echo'selected';} ?>>Selesai</option>
    </select>
  </td><td>
    <input type="submit" name="ccari" value="Tampilkan" class="btn btn-success">
  </td></tr>
</table>
</form>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Tanggal</th><th>Pengaduan</th><th>Kategori</th><th>Status</th><th>Tanggapan Pemilik</th><th>Opsi</th></tr>
<?php

$sql="select * from pengaduan where penghuni_id='$me[id]'";
if(in_array($tstatus,['menunggu','diproses','selesai'])){
  $sql=$sql." and status='$tstatus'";
}
$data=$db->sql($sql." order by waktu desc");

$a=0;
foreach ($data as $d) {
  $a++;
  $tgl=date('d-m-Y H:i',strtotime($d['waktu']));
  $judul=htmlspecialchars($d['judul']);
  $isi=nl2br(htmlspecialchars($d['isi']));
  $tanggapan=nl2br(htmlspecialchars($d['tanggapan']));
  if(empty($tanggapan)){
    $tanggapan="<i>belum ada tanggapan</i>";
  }
  $kategori = trim($d['kategori'] ?? '');
  $kat = $namakat[$kategori] ?? 'Kategori tidak ditemukan';
  $st=$namastatus[$d['status']];
  $hapus="";
  if($d['status']=='menunggu'){
    $hapus="<a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a>";
  }
  echo"<tr><td>$a</td><td>$tgl</td><td><b>$judul</b><br>$isi</td><td>$kat</td>
  <td><span class='lencana lencana-$d[status]'>$st</span></td><td>$tanggapan</td><td>$hapus</td></tr>";
}

if($a==0){
  echo"<tr><td colspan=7 align=center>Belum ada pengaduan.</td></tr>";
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