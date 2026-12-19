<?php

$id=(int)$_GET['id'];
if(!empty($id)){
$db->del("pengaduan",['id'=>$id]);
echo "<script>window.location.assign('./?page=pengaduan');</script>";
}