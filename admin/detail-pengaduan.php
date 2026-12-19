<?php

$id = (int)($_GET['id'] ?? 0);

$namakat = [
    'fasilitas' => 'Fasilitas Bersama',
    'listrik_air' => 'Listrik / Air',
    'bangunan' => 'Bangunan',
    'internet' => 'Internet',
    'lainnya' => 'Lainnya'
];

$namastatus = [
    'menunggu' => 'Menunggu',
    'diproses' => 'Diproses',
    'selesai' => 'Selesai'
];

$cari = $db->sql("SELECT a.*, p.nama, p.no_hp, k.nomor_kamar
FROM pengaduan a
JOIN penghuni p ON p.id = a.penghuni_id
LEFT JOIN kamar k ON k.id = p.kamar_id
WHERE a.id = '$id'");

$d = $cari[0] ?? null;

if (empty($d)) {
    echo "<script>window.location.assign('./?page=pengaduan');</script>";
    exit;
}

if (isset($_POST['csimpan'])) {

    $tstatus = $_POST['tstatus'] ?? '';
    $ttanggapan = str_replace(
        "\r\n",
        "\n",
        $_POST['ttanggapan'] ?? ''
    );

    if (in_array($tstatus, ['menunggu', 'diproses', 'selesai'])) {

        $db->save("pengaduan", [
            'status' => $tstatus,
            'tanggapan' => $ttanggapan
        ], ['id' => $id]);

    }

    echo "<script>window.location.assign('./?page=pengaduan');</script>";
    exit;
}

$kamar = $d['nomor_kamar'] ?: '-';

?>


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Tanggapi Pengaduan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tanggapi Pengaduan</li>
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
                    <h3 class="card-title">Detail Pengaduan</h3>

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
<table class="table table-bordered">
  <tr><th style="width:160px">Penghuni</th><td><?=htmlspecialchars($d['nama']);?> (Kamar <?=$kamar;?>) &middot; <?=htmlspecialchars($d['no_hp']);?></td></tr>
  <tr><th>Tanggal</th><td><?=date('d-m-Y H:i',strtotime($d['waktu']));?></td></tr>
  <tr><th>Kategori</th><td><?=$namakat[$d['kategori']];?></td></tr>
  <tr><th>Judul</th><td><?=htmlspecialchars($d['judul']);?></td></tr>
  <tr><th>Isi Pengaduan</th><td><?=nl2br(htmlspecialchars($d['isi']));?></td></tr>
</table>
<form method="post" action="#">
  <table class="tabel-form">
    <tr><td>Status</td><td>
      <select name="tstatus" class="form-control">
        <option value="menunggu" <?php if($d['status']=='menunggu'){echo'selected';} ?>>Menunggu</option>
        <option value="diproses" <?php if($d['status']=='diproses'){echo'selected';} ?>>Diproses</option>
        <option value="selesai" <?php if($d['status']=='selesai'){echo'selected';} ?>>Selesai</option>
      </select>
    </td></tr>
    <tr><td>Tanggapan</td><td>
      <textarea class="form-control" name="ttanggapan" rows="4" maxlength="500" placeholder="tulis tanggapan untuk penghuni"><?=htmlspecialchars($d['tanggapan']);?></textarea>
    </td></tr>
    <tr><td></td><td>
      <input type="submit" name="csimpan" value="Simpan" class="btn btn-primary">
      <a href="./?page=pengaduan" class="btn btn-secondary">Kembali</a>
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