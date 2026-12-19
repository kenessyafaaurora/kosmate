<script>
  function konfirmasi(id) {
    
    if(confirm("Apakah data akan dihapus")==true){
      window.location.assign("./?page=hapus-kamar&id="+id);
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
                <h1 class="mb-0 fs-3">Data Kamar</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Kamar</li>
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
                    <h3 class="card-title">Data Kamar</h3>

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
                      <tr><td><a href="./?page=tambah-kamar" class="btn btn-primary">Tambah</a></td><td>
                        <input type="text" name="tcari" class="form-control" placeholder="cari nomor kamar"
                        value="<?=$tcari?>">
                      </td><td>
                        <input type="submit" name="ccari" value="Cari" class="btn btn-success">
                      </td></tr>
                    </table>
                  </form>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Nomor Kamar</th><th>Harga / Bulan</th><th>Fasilitas</th><th>Status</th><th>Opsi</th></tr>
<?php

if(empty($tcari)){
  $data=$db->show("kamar");
}else{
  $data=$db->sql("select * from kamar where nomor_kamar like '%$tcari%'");
}

$a=0;
foreach ($data as $d) {
  $a++;
  $harga=number_format($d['harga'],0,',','.');
  $status=ucfirst($d['status']);
  echo"<tr><td>$a</td><td>$d[nomor_kamar]</td><td>Rp $harga</td><td>$d[fasilitas]</td><td>$status</td><td>
  <a href='./?page=tambah-kamar&id=$d[id]' class='btn btn-warning btn-sm'>Edit</a>
  <a href='javascript:konfirmasi($d[id])' class='btn btn-danger btn-sm'>Hapus</a></td></tr>";
}

if($a==0){
  echo"<tr><td colspan=6 align=center>
  Tidak ada data kamar.</td></tr>";
}else{

  if(!empty($tcari)){
    echo"<tr><td colspan=6 align=center>
  Ditemukan <font color=maroon>$a</font> data berdasarkan kata kunci <font color='maroon'>$tcari</font></td></tr>";
  }else{
    echo"<tr><td colspan=6 align=center>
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