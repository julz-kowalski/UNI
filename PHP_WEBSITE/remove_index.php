<?php

$id = $_GET['id'];
$image = $_GET['image'];
require_once( 'include/config.inc' );
require_once( 'include/dbcontroller.inc' );
$db = new dbcontroller(HOST, USER, PASS, DB);
$sql = "DELETE FROM `event` WHERE `id`=$id";
if(!$db->dropRecord($sql, $image)){
    $response = "Failed Delete";
}else{
    $response = "Success";
}
header("Location: index.php?response=$response");

?>
