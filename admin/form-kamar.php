<?php

$id=(int)$_GET['id'];

//cari dari tbl kamar berdasarkan id=$id
if(!empty($id)){
$data=$db->get("kamar",['id'=>$id]);
}

if($_POST['csimpan']){
  $tnomor=$_POST['tnomor'];
  $tharga=$_POST['tharga'];
  $tfasilitas=$_POST['tfasilitas'];
  $tstatus=$_POST['tstatus'];

  //kamar yang masih ditempati penghuni statusnya harus terisi
  if(!empty($id) && $db->countWhere("penghuni",['kamar_id'=>$id])>0){
    $tstatus='terisi';
  }

  if(empty($id)){
    $hasil=$db->insert("kamar",[
      'nomor_kamar'=>$tnomor,
      'harga'=>$tharga,
      'fasilitas'=>$tfasilitas,
      'status'=>$tstatus
    ]);
  }else{
    $hasil=$db->save("kamar",[
      'nomor_kamar'=>$tnomor,
      'harga'=>$tharga,
      'fasilitas'=>$tfasilitas,
      'status'=>$tstatus
    ],['id'=>$id]);
  }

  if($hasil==0){
    echo"<script>alert('Data gagal disimpan, nomor kamar tidak boleh sama!');</script>";
  }else{
    echo"<script>window.location.assign('./?page=kamar');</script>";
  }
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
                <h1 class="mb-0 fs-3">Form Kamar</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Kamar</li>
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
                    <h3 class="card-title">Masukkan data dengan benar</h3>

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
    <tr><td>Nomor Kamar</td><td>
      <input type="text" name="tnomor" class="form-control" value="<?=$data['nomor_kamar'];?>" required>
    </td></tr>
    <tr><td>Harga / Bulan</td><td>
      <input type="number" name="tharga" class="form-control" value="<?=$data['harga'];?>" required>
    </td></tr>
    <tr><td>Fasilitas</td><td>
      <textarea class="form-control" name="tfasilitas"><?=$data['fasilitas'];?></textarea>
    </td></tr>
    <tr><td>Status</td><td>
      <select name="tstatus" class="form-control">
        <option value="tersedia" <?php if($data['status']=='tersedia'){echo'selected';} ?>>Tersedia</option>
        <option value="terisi" <?php if($data['status']=='terisi'){echo'selected';} ?>>Terisi</option>
      </select>
    </td></tr>
    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
    </td></tr>
  </table>
</form>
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