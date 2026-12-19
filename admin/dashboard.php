<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Selamat Datang Admin</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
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
                    <h3 class="card-title">Ringkasan</h3>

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
$jkamar=count($db->show("kamar"));
$jtersedia=$db->countWhere("kamar",['status'=>'tersedia']);
$jpenghuni=count($db->show("penghuni"));
$jaduan=$db->countWhere("pengaduan",['status'=>'menunggu']);
?>
<div class="row">
              <div class="col-md-3 col-6">
                <div class="card kartu kartu-utama">
                  <div class="card-body">
                    <div class="angka"><?=$jkamar;?></div>
                    <div class="teks">Total Kamar</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3 col-6">
                <div class="card kartu kartu-emas">
                  <div class="card-body">
                    <div class="angka"><?=$jtersedia;?></div>
                    <div class="teks">Kamar Tersedia</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3 col-6">
                <div class="card kartu kartu-biru">
                  <div class="card-body">
                    <div class="angka"><?=$jpenghuni;?></div>
                    <div class="teks">Jumlah Penghuni</div>
                  </div>
                </div>
              </div>
              <div class="col-md-3 col-6">
                <div class="card kartu kartu-jingga">
                  <div class="card-body">
                    <div class="angka"><?=$jaduan;?></div>
                    <div class="teks">Pengaduan Menunggu</div>
                  </div>
                </div>
              </div>
</div>
<?php
$jbayar=$db->countWhere("pembayaran",['status'=>'menunggu']);
$jproses=$db->countWhere("pengaduan",['status'=>'diproses']);
$r=$db->sql("select jenis, sum(jumlah) as total from kas group by jenis");
$saldo=0;
foreach ($r as $x) {
  if($x['jenis']=='masuk'){
    $saldo=$saldo+$x['total'];
  }else{
    $saldo=$saldo-$x['total'];
  }
}
?>
<div class="row">
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-jingga">
                  <div class="card-body">
                    <div class="angka"><?=$jbayar;?></div>
                    <div class="teks">Pembayaran Menunggu Verifikasi</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-biru">
                  <div class="card-body">
                    <div class="angka"><?=$jproses;?></div>
                    <div class="teks">Pengaduan Sedang Diproses</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-emas">
                  <div class="card-body">
                    <div class="angka"><?='Rp '.number_format($saldo,0,',','.');?></div>
                    <div class="teks">Saldo Kas Bersama</div>
                  </div>
                </div>
              </div>
</div>
<p class="mb-0">Pilih menu di samping untuk mengelola kamar, penghuni, pengaduan, pembayaran, pengumuman, dan kas bersama.</p>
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