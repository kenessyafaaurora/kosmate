<?php

$id=(int)$_GET['id'];

//cari dari tbl penghuni berdasarkan id=$id
if(!empty($id)){
$data=$db->get("penghuni",['id'=>$id]);
$akun=$db->get("users",['id'=>$data['user_id']]);
}

if($_POST['csimpan']){
  $tuser=$_POST['tuser'];
  $tpass=$_POST['tpass'];
  $tnama=$_POST['tnama'];
  $tkamar=$_POST['tkamar'];
  $thp=$_POST['thp'];
  $ttgl=$_POST['ttgl'];

  if(empty($id)){
    //akun dibuat dulu, baru data penghuninya
    $hasil=$db->insert("users",[
      'user'=>$tuser,
      'pass'=>md5($tpass),
      'role'=>'penghuni'
    ]);

    if($hasil==0){
      echo"<script>alert('Username sudah dipakai, gunakan username lain!');</script>";
    }else{
      $u=$db->get("users",['user'=>$tuser]);
      $db->insert("penghuni",[
        'user_id'=>$u['id'],
        'nama'=>$tnama,
        'kamar_id'=>$tkamar,
        'no_hp'=>$thp,
        'tanggal_masuk'=>$ttgl
      ]);
      $db->save("kamar",['status'=>'terisi'],['id'=>$tkamar]);
      echo"<script>window.location.assign('./?page=penghuni');</script>";
    }
  }else{
    $db->save("penghuni",[
      'nama'=>$tnama,
      'kamar_id'=>$tkamar,
      'no_hp'=>$thp,
      'tanggal_masuk'=>$ttgl
    ],['id'=>$id]);

    //password hanya diganti kalau diisi
    if(!empty($tpass)){
      $db->save("users",['pass'=>md5($tpass)],['id'=>$data['user_id']]);
    }

    //kalau pindah kamar, kamar lama jadi tersedia dan kamar baru jadi terisi
    if($tkamar!=$data['kamar_id']){
      if(!empty($data['kamar_id'])){
        $db->save("kamar",['status'=>'tersedia'],['id'=>$data['kamar_id']]);
      }
      $db->save("kamar",['status'=>'terisi'],['id'=>$tkamar]);
    }
    echo"<script>window.location.assign('./?page=penghuni');</script>";
  }
}

//kamar yang bisa dipilih: yang masih tersedia dan kamar penghuni itu sendiri
$kamar=$db->sql("select * from kamar where status='tersedia' or id='$data[kamar_id]' order by nomor_kamar");

?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Form Penghuni</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Penghuni</li>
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
    <tr><td>Username</td><td>
      <input type="text" name="tuser" class="form-control" value="<?=$akun['user'];?>" <?php if(!empty($id)){echo'readonly';} ?> required>
    </td></tr>
    <tr><td>Password</td><td>
      <input type="password" name="tpass" class="form-control" <?php if(empty($id)){echo'required';}else{echo'placeholder="kosongkan jika tidak diganti"';} ?>>
    </td></tr>
    <tr><td>Nama</td><td>
      <input type="text" name="tnama" class="form-control" value="<?=htmlspecialchars($data['nama']);?>" required>
    </td></tr>
    <tr><td>Kamar</td><td>
      <select name="tkamar" class="form-control" required>
        <option value="">- pilih kamar -</option>
<?php
foreach ($kamar as $k) {
  $pilih="";
  if($k['id']==$data['kamar_id']){
    $pilih="selected";
  }
  echo"<option value='$k[id]' $pilih>$k[nomor_kamar]</option>";
}
?>
      </select>
    </td></tr>
    <tr><td>No HP</td><td>
      <input type="text" name="thp" class="form-control" value="<?=htmlspecialchars($data['no_hp']);?>">
    </td></tr>
    <tr><td>Tanggal Masuk</td><td>
      <input type="date" name="ttgl" class="form-control" value="<?php if(empty($id)){echo date('Y-m-d');}else{echo $data['tanggal_masuk'];} ?>" required>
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