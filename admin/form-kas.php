<?php

$id=(int)$_GET['id'];

//cari dari tbl kas berdasarkan id=$id
if(!empty($id)){
$data=$db->get("kas",['id'=>$id]);
}

if($_POST['csimpan']){
  $tjenis=$_POST['tjenis'];
  $tket=$_POST['tket'];
  $tjumlah=(int)$_POST['tjumlah'];
  $ttgl=$_POST['ttgl'];

  if(!in_array($tjenis,['masuk','keluar']) || $tjumlah<=0){
    echo"<script>alert('Jenis atau jumlah tidak valid!');</script>";
  }else{
    if(empty($id)){
      $hasil=$db->insert("kas",[
        'jenis'=>$tjenis,
        'keterangan'=>$tket,
        'jumlah'=>$tjumlah,
        'tanggal'=>$ttgl
      ]);
    }else{
      $hasil=$db->save("kas",[
        'jenis'=>$tjenis,
        'keterangan'=>$tket,
        'jumlah'=>$tjumlah,
        'tanggal'=>$ttgl
      ],['id'=>$id]);
    }

    if($hasil==0){
      echo"<script>alert('Data gagal disimpan, periksa kembali isiannya!');</script>";
    }else{
      echo"<script>window.location.assign('./?page=kas');</script>";
    }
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
                <h1 class="mb-0 fs-3">Form Kas</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Kas</li>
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
    <tr><td>Jenis</td><td>
      <select name="tjenis" class="form-control">
        <option value="masuk" <?php if($data['jenis']=='masuk'){echo'selected';} ?>>Pemasukan (iuran)</option>
        <option value="keluar" <?php if($data['jenis']=='keluar'){echo'selected';} ?>>Pengeluaran (beli gas, dll)</option>
      </select>
    </td></tr>
    <tr><td>Keterangan</td><td>
      <input type="text" name="tket" class="form-control" maxlength="150" value="<?=htmlspecialchars($data['keterangan']);?>" placeholder="contoh: Beli gas 3 kg" required>
    </td></tr>
    <tr><td>Jumlah (Rp)</td><td>
      <input type="number" name="tjumlah" class="form-control" min="1" value="<?=$data['jumlah'];?>" required>
    </td></tr>
    <tr><td>Tanggal</td><td>
      <input type="date" name="ttgl" class="form-control" value="<?php if(empty($id)){echo date('Y-m-d');}else{echo $data['tanggal'];} ?>" required>
    </td></tr>
    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
      <a href="./?page=kas" class="btn btn-secondary">Batal</a>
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