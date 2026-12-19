<?php
$p=$_GET['page'];

switch ($p) {
	case 'kamar':
		require_once 'info-kamar.php';
		break;
	case 'pengaduan':
		require_once 'pengaduan.php';
		break;
	case 'tambah-pengaduan':
		require_once 'form-pengaduan.php';
		break;
	case 'hapus-pengaduan':
		require_once 'delete-pengaduan.php';
		break;
	case 'pembayaran':
		require_once 'pembayaran.php';
		break;
	case 'tambah-pembayaran':
		require_once 'form-pembayaran.php';
		break;
	case 'hapus-pembayaran':
		require_once 'delete-pembayaran.php';
		break;
	case 'pengumuman':
		require_once 'pengumuman.php';
		break;
	case 'kas':
		require_once 'kas.php';
		break;
	case 'ubah-password':
    	require_once 'ubah-password.php';
   		break;
	default:
		require_once 'dashboard.php';
		break;
}