<?php

$id=(int)$_GET['id'];

//cari dari tbl pengumuman berdasarkan id=$id
if(!empty($id)){
$data=$db->get("pengumuman",['id'=>$id]);
}


if($_POST['csimpan']){
  $tjudul=$_POST['tjudul'];
  $tisi=str_replace("\r\n","\n",$_POST['tisi']);
  //2026-11-12 16:33:00
  $waktu=date('Y-m-d H:i:s');
  $tfile=$_FILES['tfile'];
  $namafile=basename($tfile['name']);
  $ukuran=$tfile['size']/1024; // KB
  $ekstensi=strtolower(pathinfo($namafile,PATHINFO_EXTENSION));
  $folder=__DIR__."/../assets/img/";
  $error="";

  //lampiran boleh kosong, kalau diisi harus gambar (jpg/jpeg/png) maksimal 500KB
  if(!empty($namafile)){
    if(!in_array($ekstensi,['jpg','jpeg','png']) || !getimagesize($tfile['tmp_name'])){
      $error="lampiran harus file gambar (jpg/jpeg/png)";
    }elseif($ukuran>500){
      $error="ukuran file max 500KB, file anda terlalu besar";
    }
  }

  if($error==""){
    $isi=[
      'judul'=>$tjudul,
      'isipengumuman'=>$tisi,
      'waktu'=>$waktu
    ];

    if(!empty($namafile)){
      //nama file diberi awalan waktu supaya tidak menimpa gambar lain
      $namabaru=time()."_".preg_replace('/[^A-Za-z0-9._-]/','_',$namafile);

      if(move_uploaded_file($tfile['tmp_name'],$folder.$namabaru)){
        $isi['gambar']=$namabaru;
      }else{
        $error="gambar gagal disimpan, pastikan folder assets/img sudah ada";
      }
    }
  }

  if($error==""){
    if(empty($id)){
      $hasil=$db->insert("pengumuman",$isi);
    }else{
      $hasil=$db->save("pengumuman",$isi,['id'=>$id]);
    }

    if($hasil==0){
      //gagal masuk database, gambar yang terlanjur diunggah dihapus lagi
      if(!empty($isi['gambar']) && file_exists($folder.$isi['gambar'])){
        unlink($folder.$isi['gambar']);
      }
      $error="data gagal disimpan, pastikan isian tidak terlalu panjang dan tabel pengumuman sudah punya kolom gambar";
    }elseif(!empty($isi['gambar']) && !empty($data['gambar'])){
      //gambar lama dihapus kalau diganti
      if(file_exists($folder.basename($data['gambar']))){
        unlink($folder.basename($data['gambar']));
      }
    }
  }

  if($error==""){
    echo"<script>window.location.assign('./?page=pengumuman');</script>";
  }else{
    echo "<script>alert('$error');</script>";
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
                <h1 class="mb-0 fs-3">Form Pengumuman</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Form Pengumuman</li>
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
<form method="post" action="#" enctype="multipart/form-data">
  <table class="tabel-form">
    <tr><td>Judul</td><td>
      <input type="text" name="tjudul" class="form-control" maxlength="50" value="<?=htmlspecialchars($data['judul']);?>" required>
    </td></tr>
    <tr><td>Isi Pengumuman</td><td>
      <textarea class="form-control" name="tisi" rows="5" maxlength="255" required><?=htmlspecialchars($data['isipengumuman']);?></textarea>
    </td></tr>
    <tr><td>Lampiran</td><td>
      <input type="file" name="tfile" class="form-control" accept=".jpg,.jpeg,.png">
      <small class="text-secondary">Boleh dikosongkan. Format JPG atau PNG, maksimal 500 KB. Saat edit, kosongkan kalau gambar tidak diganti.</small>
    </td></tr>
    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
      <a href="./?page=pengumuman" class="btn btn-secondary">Batal</a>
    </td></tr>
  </table>
</form>
<?php

if($data['gambar']!=""){
  echo"<p class='mt-3 mb-1'>Gambar saat ini:</p>";
  echo"<img src='../assets/img/".htmlspecialchars($data['gambar'])."' class='gambar-preview'>";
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