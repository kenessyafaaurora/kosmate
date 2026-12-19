<?php

$id=(int)$_GET['id'];
$u=$db->get("users",['user'=>$_SESSION['user']]);
$me=$db->get("penghuni",['user_id'=>$u['id']]);

if(!empty($id)){
  //hanya pembayaran sendiri yang belum lunas yang boleh dihapus
  $d=$db->sql("select * from pembayaran where id='$id' and penghuni_id='$me[id]' and status<>'lunas'");
  if(count($d)>0){
    unlink(__DIR__."/../uploads/bukti/".basename($d[0]['bukti']));
    $db->del("pembayaran",['id'=>$id]);
  }
}
echo "<script>window.location.assign('./?page=pembayaran');</script>";