<?php
$tstatus=$_POST['tstatus'];
$u=$db->get("users",['user'=>$_SESSION['user']]);
$saya=$db->get("penghuni",['user_id'=>$u['id']]);
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Info Kamar</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Info Kamar</li>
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
                    <h3 class="card-title">Daftar Kamar</h3>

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
  <table class="tabel-form">
    <tr><td>
      <select name="tstatus" class="form-control">
        <option value="">Semua kamar</option>
        <option value="tersedia" <?php if($tstatus=='tersedia'){echo'selected';} ?>>Tersedia</option>
        <option value="terisi" <?php if($tstatus=='terisi'){echo'selected';} ?>>Terisi</option>
      </select>
    </td><td>
      <input type="submit" name="ccari" value="Tampilkan" class="btn btn-success">
    </td></tr>
  </table>
</form>
<table class="table table-striped table-bordered table-hover">
  <tr><th>No</th><th>Nomor Kamar</th><th>Harga / Bulan</th><th>Fasilitas</th><th>Status</th></tr>
<?php

if(empty($tstatus)){
  $data=$db->show("kamar");
}else{
  $data=$db->getWhere("kamar",['status'=>$tstatus]);
}

$a=0;
foreach ($data as $d) {
  $a++;
  $harga=number_format($d['harga'],0,',','.');
  $status=ucfirst($d['status']);
  if($d['id']==$saya['kamar_id']){
    $status="$status (kamar kamu)";
  }
  echo"<tr><td>$a</td><td>$d[nomor_kamar]</td><td>Rp $harga</td><td>$d[fasilitas]</td><td>$status</td></tr>";
}

if($a==0){
  echo"<tr><td colspan=5 align=center>Tidak ada data kamar.</td></tr>";
}else{
  echo"<tr><td colspan=5 align=center>Ditemukan <font color=maroon>$a</font> kamar.</td></tr>";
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