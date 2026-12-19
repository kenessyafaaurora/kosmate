<?php

$id=(int)$_GET['id'];
if(!empty($id)){

//kamar yang masih ditempati tidak boleh dihapus
if($db->countWhere("penghuni",['kamar_id'=>$id])>0){
  echo "<script>alert('Kamar masih ditempati penghuni, pindahkan penghuninya dulu!');window.location.assign('./?page=kamar');</script>";
}else{
  $db->del("kamar",['id'=>$id]);
  echo "<script>window.location.assign('./?page=kamar');</script>";
}
}