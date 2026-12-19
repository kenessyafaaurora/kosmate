<?php

$id=(int)$_GET['id'];
$aksi=$_GET['aksi'];
$bulan=$_GET['bulan'];

if(!empty($id) && ($aksi=='lunas' || $aksi=='ditolak')){
  $db->save("pembayaran",['status'=>$aksi],['id'=>$id]);
}
echo "<script>window.location.assign('./?page=pembayaran&bulan=$bulan');</script>";