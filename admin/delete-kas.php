<?php

$id=(int)$_GET['id'];
if(!empty($id)){
$db->del("kas",['id'=>$id]);
echo "<script>window.location.assign('./?page=kas');</script>";
}