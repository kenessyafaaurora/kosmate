<?php
$u=$db->get("users",['user'=>$_SESSION['user']]);
$p=$db->get("penghuni",['user_id'=>$u['id']]);
$k=$db->get("kamar",['id'=>$p['kamar_id']]);
?>

<?php
$jaduan=count($db->sql("select id from pengaduan where penghuni_id='$p[id]' and status<>'selesai'"));
$bayar=$db->sql("select status from pembayaran where penghuni_id='$p[id]' and bulan='".date('Y-m')."' order by waktu desc");
$statusbayar="Belum bayar";
foreach ($bayar as $b) {
  if($b['status']=='lunas'){
    $statusbayar="Lunas";
    break;
  }elseif($b['status']=='menunggu'){
    $statusbayar="Menunggu verifikasi";
  }elseif($statusbayar=="Belum bayar"){
    $statusbayar="Ditolak";
  }
}
$kas=$db->sql("select jenis, sum(jumlah) as total from kas group by jenis");
$saldo=0;
foreach ($kas as $x) {
  if($x['jenis']=='masuk'){
    $saldo=$saldo+$x['total'];
  }else{
    $saldo=$saldo-$x['total'];
  }
}
$info=$db->sql("select * from pengumuman order by waktu desc limit 3");
?>

<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Selamat Datang, <?=htmlspecialchars($p['nama']);?></h1>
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
                    <h3 class="card-title">Data Saya</h3>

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
<?php if(empty($p['kamar_id'])){ ?>
<div class="alert alert-warning">Kamar kamu belum ditentukan. Silakan hubungi pemilik kos.</div>
<?php } ?>
<div class="row">
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-utama">
                  <div class="card-body">
                    <div class="angka"><?=$k['nomor_kamar']?:'-';?></div>
                    <div class="teks">Kamar Saya</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-emas">
                  <div class="card-body">
                    <div class="angka"><?='Rp '.number_format($k['harga'],0,',','.');?></div>
                    <div class="teks">Harga per Bulan</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-biru">
                  <div class="card-body">
                    <div class="angka"><?=date('d-m-Y',strtotime($p['tanggal_masuk']));?></div>
                    <div class="teks">Tanggal Masuk</div>
                  </div>
                </div>
              </div>
</div>
<div class="row">
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-jingga">
                  <div class="card-body">
                    <div class="angka"><?=$jaduan;?></div>
                    <div class="teks">Pengaduan Belum Selesai</div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-12">
                <div class="card kartu kartu-biru">
                  <div class="card-body">
                    <div class="angka"><?=$statusbayar;?></div>
                    <div class="teks">Pembayaran Bulan Ini</div>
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
<h5 class="mt-2">Pengumuman Terbaru</h5>
<?php
if(count($info)==0){
  echo"<p class='text-secondary'>Belum ada pengumuman.</p>";
}
foreach ($info as $i) {
  $judul=htmlspecialchars($i['judul']);
  $isi=nl2br(htmlspecialchars($i['isipengumuman']));
  $tgl=date('d-m-Y',strtotime($i['waktu']));
  $gambar="";
  if($i['gambar']!=""){
    $file=htmlspecialchars($i['gambar']);
    $gambar="<div class='mt-2'><img src='../assets/img/$file' class='gambar-kecil'></div>";
  }
  echo"<div class='item-pengumuman'><b>$judul</b> <small class='text-secondary'>($tgl)</small><div class='mt-1'>$isi</div>$gambar</div>";
}
?>
<p class="mb-0 mt-3">Melalui website ini kamu dapat menyampaikan pengaduan, mengirim bukti pembayaran, melihat pengumuman, dan memantau kas bersama.</p>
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