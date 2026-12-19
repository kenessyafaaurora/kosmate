<?php
session_start();
error_reporting(0);
date_default_timezone_set("asia/jakarta");
require_once 'config.php';
$db=new Database();

if($_POST['cdaftar']){
  $tnama=$_POST['tnama'];
  $tuser=$_POST['tuser'];
  $thp=$_POST['thp'];
  $tpass=$_POST['tpass'];
  $tulang=$_POST['tulang'];

  if(!preg_match('/^[A-Za-z0-9_]+$/',$tuser)){
    echo "<script>alert('Username hanya boleh huruf, angka, dan garis bawah!');</script>";
  }elseif(strlen($tpass)<6){
    echo "<script>alert('Password minimal 6 karakter!');</script>";
  }elseif($tpass!=$tulang){
    echo "<script>alert('Password dan ulangi password tidak sama!');</script>";
  }else{
    //akun dibuat dulu, baru data penghuninya
    $hasil=$db->insert("users",[
      'user'=>$tuser,
      'pass'=>md5($tpass),
      'role'=>'penghuni'
    ]);

    if($hasil==0){
      echo "<script>alert('Username sudah dipakai, gunakan username lain!');</script>";
    }else{
      $u=$db->get("users",['user'=>$tuser]);
      $db->insert("penghuni",[
        'user_id'=>$u['id'],
        'nama'=>$tnama,
        'no_hp'=>$thp,
        'tanggal_masuk'=>date('Y-m-d')
      ]);
      echo "<script>alert('Pendaftaran berhasil, silakan login.');window.location.assign('./');</script>";
    }
  }
}

?>


<!doctype html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>KosMate | Daftar</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#8c2f39" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./assets/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
      integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
    <link rel="stylesheet" href="./css/kosmate.css" />
    <!--end::Required Plugin(AdminLTE)-->
  </head>
  <!--begin::Body-->
  <body class="halaman-masuk">
    <div class="kotak-masuk">
      <div class="sisi-kiri">
        <i class="bi bi-house-door-fill logo-kos"></i>
        <h1>KosMate</h1>
        <p>Daftar dulu, lalu pemilik kos akan mengatur kamarmu.</p>
      </div>
      <div class="sisi-kanan">
        <h2>Daftar Akun</h2>
        <p class="text-secondary">Isi data berikut untuk membuat akun penghuni.</p>
        <form action="#" method="post">
          <div class="mb-3">
            <label for="tnama" class="form-label">Nama lengkap</label>
            <input id="tnama" name="tnama" type="text" class="form-control" value="<?=htmlspecialchars($tnama);?>" required />
          </div>
          <div class="row">
            <div class="col-sm-6 mb-3">
              <label for="tuser" class="form-label">Username</label>
              <input id="tuser" name="tuser" type="text" class="form-control" value="<?=htmlspecialchars($tuser);?>" required />
            </div>
            <div class="col-sm-6 mb-3">
              <label for="thp" class="form-label">No HP</label>
              <input id="thp" name="thp" type="text" class="form-control" value="<?=htmlspecialchars($thp);?>" />
            </div>
          </div>
          <div class="row">
            <div class="col-sm-6 mb-3">
              <label for="tpass" class="form-label">Password</label>
              <input id="tpass" name="tpass" type="password" class="form-control" minlength="6" required />
            </div>
            <div class="col-sm-6 mb-3">
              <label for="tulang" class="form-label">Ulangi password</label>
              <input id="tulang" name="tulang" type="password" class="form-control" minlength="6" required />
            </div>
          </div>
          <input type="submit" class="btn btn-primary w-100" name="cdaftar" value="Daftar">
        </form>
        <p class="pindah">Sudah punya akun? <a href="./">Masuk di sini</a></p>
      </div>
    </div>
  </body>
  <!--end::Body-->
</html>