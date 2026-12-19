<?php

$id=(int)$_GET['id'];
if(!empty($id)){
$d=$db->get("penghuni",['id'=>$id]);

//kamar yang ditinggalkan kembali tersedia
if(!empty($d['kamar_id'])){
  $db->save("kamar",['status'=>'tersedia'],['id'=>$d['kamar_id']]);
}

//bukti pembayaran penghuni ikut dihapus dari folder
$bayar=$db->getWhere("pembayaran",['penghuni_id'=>$id]);
foreach ($bayar as $b) {
  $file=__DIR__."/../uploads/bukti/".basename($b['bukti']);
  if(file_exists($file)){
    unlink($file);
  }
}

//menghapus akun, data penghuni ikut terhapus
$db->del("users",['id'=>$d['user_id']]);
echo "<script>window.location.assign('./?page=penghuni');</script>";
}