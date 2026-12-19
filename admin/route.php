<?php
$p=$_GET['page'];

switch ($p) {
	case 'kamar':
		require_once 'kamar.php';
		break;
	case 'tambah-kamar':
		require_once 'form-kamar.php';
		break;
	case 'hapus-kamar':
		require_once 'delete-kamar.php';
		break;
	case 'penghuni':
		require_once 'penghuni.php';
		break;
	case 'tambah-penghuni':
		require_once 'form-penghuni.php';
		break;
	case 'hapus-penghuni':
		require_once 'delete-penghuni.php';
		break;
	case 'pengaduan':
		require_once 'pengaduan.php';
		break;
	case 'detail-pengaduan':
		require_once 'detail-pengaduan.php';
		break;
	case 'hapus-pengaduan':
		require_once 'delete-pengaduan.php';
		break;
	case 'pembayaran':
		require_once 'pembayaran.php';
		break;
	case 'verifikasi-pembayaran':
		require_once 'verifikasi-pembayaran.php';
		break;
	case 'pengumuman':
		require_once 'pengumuman.php';
		break;
	case 'tambah-pengumuman':
		require_once 'form-pengumuman.php';
		break;
	case 'hapus-pengumuman':
		require_once 'delete-pengumuman.php';
		break;
	case 'kas':
		require_once 'kas.php';
		break;
	case 'tambah-kas':
		require_once 'form-kas.php';
		break;
	case 'hapus-kas':
		require_once 'delete-kas.php';
		break;

	default:
		require_once 'dashboard.php';
		break;
}