<?php
$data=$db->sql("select * from pengumuman order by waktu desc");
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
                    <h3 class="card-title">Pengumuman dari Pemilik Kos</h3>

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
if(count($data)==0){
  echo"<p class='text-secondary mb-0'>Belum ada pengumuman.</p>";
}
foreach ($data as $d) {
  $judul=htmlspecialchars($d['judul']);
  $isi=nl2br(htmlspecialchars($d['isipengumuman']));
  $tgl=date('d-m-Y H:i',strtotime($d['waktu']));
  $gambar="";
  if($d['gambar']!=""){
    $file=htmlspecialchars($d['gambar']);
    $gambar="<div class='mt-2'><a href='../assets/img/$file' target='_blank'><img src='../assets/img/$file' class='gambar-pengumuman'></a></div>";
  }
  echo"<div class='item-pengumuman'><b>$judul</b><br><small class='text-secondary'>$tgl</small><div class='mt-1'>$isi</div>$gambar</div>";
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