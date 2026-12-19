<?php

$id=(int)$_GET['id'];
if(!empty($id)){

$d=$db->get("pengumuman",['id'=>$id]);
if($d['gambar']!=""){
  $file=__DIR__."/../assets/img/".basename($d['gambar']);
  if(file_exists($file)){
    unlink($file);
  }
}

$db->del("pengumuman",['id'=>$id]);
echo "<script>window.location.assign('./?page=pengumuman');</script>";
}