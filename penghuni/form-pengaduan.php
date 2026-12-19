<?php

$u=$db->get("users",['user'=>$_SESSION['user']]);
$me=$db->get("penghuni",['user_id'=>$u['id']]);

if(isset($_POST['csimpan'])){
  $tjudul=$_POST['tjudul'];
  $tkategori=$_POST['tkategori'];
  $tisi=str_replace("\r\n","\n",$_POST['tisi']);
  $waktu=date('Y-m-d H:i:s');

  if(!in_array($tkategori,['fasilitas','listrik_air','bangunan','internet','lainnya'])){
    $tkategori='lainnya';
  }

  $hasil=$db->insert("pengaduan",[
    'penghuni_id'=>$me['id'],
    'judul'=>$tjudul,
    'kategori'=>$tkategori,
    'isi'=>$tisi,
    'status'=>'menunggu',
    'waktu'=>$waktu
  ]);

  if($hasil==0){
    echo"<script>alert('Pengaduan gagal dikirim, periksa kembali isiannya!');</script>";
  }else{
    echo"<script>window.location.assign('./?page=pengaduan');</script>";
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
                <h1 class="mb-0 fs-3">Buat Pengaduan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Buat Pengaduan</li>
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
                    <h3 class="card-title">Sampaikan keluhanmu</h3>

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
  <div class="form-pengaduan">
    <div class="mb-3">
      <label class="form-label fw-semibold">Judul</label>
      <input type="text" name="tjudul" class="form-control"
        maxlength="100"
        placeholder="Contoh: Lampu kamar mandi mati" required>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Kategori</label>
      <select name="tkategori" class="form-control" required>
        <option value="fasilitas">Fasilitas Bersama</option>
        <option value="listrik_air">Listrik / Air</option>
        <option value="bangunan">Bangunan</option>
        <option value="internet">Internet</option>
        <option value="lainnya">Lainnya</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Isi Pengaduan</label>
      <textarea class="form-control" name="tisi" rows="5"
        maxlength="500"
        placeholder="Jelaskan keluhanmu (maksimal 500 karakter)"
        required></textarea>
    </div>

    <div class="mt-3">
      <button type="submit" name="csimpan" value="1"
        class="btn btn-primary">Kirim</button>
      <a href="./?page=pengaduan"
        class="btn btn-secondary">Batal</a>
    </div>
  </div>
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