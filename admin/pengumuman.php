<script>
  function konfirmasi(id) {
    
    if(confirm("Apakah data akan dihapus")==true){
      window.location.assign("./?page=hapus-pengumuman&id="+id);
    }
  }
</script>

<?php
$tcari=$_POST['tcari'];
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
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
                    <h3 class="card-title">Data Pengumuman</h3>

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
                      <tr><td><a href="./?page=tambah-pengumuman" class="btn btn-primary">Tambah</a></td><td>
                        <input type="text" name="tcari" class="form-control" placeholder="cari judul"
                        value="<?=$tcari?>">
                      </td><td>
                        <input type="submit" name="ccari" value="Cari" class="btn btn-success">
                      </td></tr>
                    </table>
                  </form>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Gambar</th><th>Judul Pengumuman</th><th>Tanggal Pengumuman</th><th>Opsi</th></tr>
<?php

if(empty($tcari)){
  $data=$db->sql("select * from pengumuman order by waktu desc");
}else{
  $data=$db->sql("select * from pengumuman where judul like '%$tcari%' order by waktu desc");
}

$a=0;
foreach ($data as $d) {
  $a++;

  if($d['gambar']!=""){
    $file=htmlspecialchars($d['gambar']);
    $gambar="<a href='../assets/img/$file' target='_blank'><img src='../assets/img/$file' class='gambar-kecil'></a>";
  }else{
    $gambar="<i class='text-secondary'>No Picture!</i>";
  }

  $judul=htmlspecialchars($d['judul']);
  $tgl=date('d-m-Y H:i',strtotime($d['waktu']));
  echo"<tr><td>$a</td><td>$gambar</td><td>$judul</td><td>$tgl</td><td>
  <a href='./?page=tambah-pengumuman&id=$d[id]' class='btn btn-warning btn-sm'>Edit</a>
  <a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a></td></tr>";
}

if($a==0){
  echo"<tr><td colspan=5 align=center>
  Tidak ditemukan data berdasarkan kata kunci <font color='red'>$tcari</font></td></tr>";
}else{

  if(!empty($tcari)){
    echo"<tr><td colspan=5 align=center>
  Ditemukan <font color=maroon>$a</font> data berdasarkan kata kunci <font color='maroon'>$tcari</font></td></tr>";
  }else{
    echo"<tr><td colspan=5 align=center>
    Ditemukan <font color=maroon>$a</font> data.</td></tr>";
  }
  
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