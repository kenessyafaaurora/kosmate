<?php

$id=(int)$_GET['id'];
$u=$db->get("users",['user'=>$_SESSION['user']]);
$me=$db->get("penghuni",['user_id'=>$u['id']]);

if(!empty($id)){
  //hanya pengaduan sendiri yang masih menunggu yang boleh dihapus
  $d=$db->get("pengaduan",['id'=>$id,'penghuni_id'=>$me['id'],'status'=>'menunggu']);
  if(!empty($d)){
    $db->del("pengaduan",['id'=>$id]);
  }
}
echo "<script>window.location.assign('./?page=pengaduan');</script>";