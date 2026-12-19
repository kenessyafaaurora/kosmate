<?php

$u=$db->get("users",['user'=>$_SESSION['user']]);
$me=$db->get("penghuni",['user_id'=>$u['id']]);
$namabulan=[1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];

if($_POST['csimpan']){
  $tbulan=$_POST['tbulan'];
  $nama=$_FILES['tbukti']['name'];
  $tmp=$_FILES['tbukti']['tmp_name'];
  $ukuran=$_FILES['tbukti']['size'];
  $ekstensi=strtolower(pathinfo($nama,PATHINFO_EXTENSION));

  if(!preg_match('/^[0-9]{4}-[0-9]{2}$/',$tbulan)){
    echo"<script>alert('Bulan tidak valid!');</script>";
  }elseif(!in_array($ekstensi,['jpg','jpeg','png'])){
    echo"<script>alert('Bukti harus berupa gambar JPG atau PNG!');</script>";
  }elseif($ukuran==0 || $ukuran>2000000){
    echo"<script>alert('File kosong atau lebih dari 2 MB!');</script>";
  }elseif(!getimagesize($tmp)){
    echo"<script>alert('File bukan gambar yang valid!');</script>";
  }else{
    //bulan yang sudah dikirim (menunggu atau lunas) tidak boleh dikirim lagi
    $ada=$db->sql("select * from pembayaran where penghuni_id='$me[id]' and bulan='$tbulan' and status<>'ditolak'");

    if(count($ada)>0){
      echo"<script>alert('Pembayaran bulan itu sudah dikirim.');</script>";
    }else{
      $namabaru="bukti_".$me['id']."_".time().".".$ekstensi;
      move_uploaded_file($tmp,__DIR__."/../uploads/bukti/".$namabaru);

      $db->insert("pembayaran",[
        'penghuni_id'=>$me['id'],
        'bulan'=>$tbulan,
        'bukti'=>$namabaru,
        'status'=>'menunggu',
        'waktu'=>date('Y-m-d H:i:s')
      ]);
      echo"<script>window.location.assign('./?page=pembayaran');</script>";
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
                <h1 class="mb-0 fs-3">Kirim Pembayaran</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kirim Pembayaran</li>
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
                    <h3 class="card-title">Unggah bukti transfer</h3>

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
if(empty($me['kamar_id'])){
  echo"<div class='alert alert-warning mb-0'>Kamar kamu belum ditentukan, jadi pembayaran belum bisa dikirim. Silakan hubungi pemilik kos.</div>";
}else{
?>
<form method="post" action="#" enctype="multipart/form-data">
  <table class="tabel-form">
    <tr><td>Bulan</td><td>
      <select name="tbulan" class="form-control">
<?php
for($i=-2;$i<=3;$i++){
  $ts=mktime(0,0,0,date('n')+$i,1,date('Y'));
  $nilai=date('Y-m',$ts);
  $label=$namabulan[(int)date('n',$ts)]." ".date('Y',$ts);
  $pilih="";
  if($i==0){
    $pilih="selected";
  }
  echo"<option value='$nilai' $pilih>$label</option>";
}
?>
      </select>
    </td></tr>
    <tr><td>Bukti Transfer</td><td>
      <input type="file" name="tbukti" class="form-control" accept=".jpg,.jpeg,.png" required>
      <small class="text-secondary">Format JPG atau PNG, maksimal 2 MB.</small>
    </td></tr>
    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Kirim" class="btn btn-primary">
      <a href="./?page=pembayaran" class="btn btn-secondary">Batal</a>
    </td></tr>
  </table>
</form>
<?php
}
?>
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