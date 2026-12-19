<?php
session_start();
error_reporting(0);
if($_POST['clogin']){
  $tuser=$_POST['tuser'];
  $tpass=md5($_POST['tpass']);

  require_once 'config.php';

  $db=new Database();
  $ada=$db->countWhere("users",[
    'user'=>$tuser,
    'pass'=>$tpass
  ]);

  if($ada>0){
    $d=$db->get("users",['user'=>$tuser]);
   $role = $d['role'];

if (!in_array($role, ['admin', 'penghuni'])) {
    echo "<script>alert('Role akun tidak valid!');</script>";
} else {
    unset($_SESSION['admin']);
    unset($_SESSION['penghuni']);

    $_SESSION[$role] = true;
    $_SESSION['user'] = $tuser;

    header("location: ./$role");
    exit;
}
  }else{
    echo "<script>alert('Username atau Password Salah!');</script>";
  }

}

?>


<!doctype html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>KosMate | Login</title>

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
        <p>Pengaduan, pembayaran, dan kas bersama kos dicatat di satu tempat.</p>
      </div>
      <div class="sisi-kanan">
        <h2>Masuk</h2>
        <p class="text-secondary">Silakan login dengan akun kamu.</p>
        <form action="#" method="post">
          <div class="mb-3">
            <label for="tuser" class="form-label">Username</label>
            <input id="tuser" name="tuser" type="text" class="form-control" required />
          </div>
          <div class="mb-3">
            <label for="tpass" class="form-label">Password</label>
            <input id="tpass" name="tpass" type="password" class="form-control" required />
          </div>
          <input type="submit" class="btn btn-primary w-100" name="clogin" value="Masuk">
        </form>
        <p class="pindah">Belum punya akun? <a href="daftar.php">Daftar dulu</a></p>
      </div>
    </div>
  </body>
  <!--end::Body-->
</html>