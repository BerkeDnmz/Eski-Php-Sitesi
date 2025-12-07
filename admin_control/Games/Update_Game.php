<?php
session_start();
if($_SESSION["username"]!="Admin") header("location: ../../index.php");
require_once("../functions.php");
$baglanti = baglan();
$g_id = $_POST["g_id"];
$g_name = htmlspecialchars($_POST["g_name"]);
$g_img = $_POST["g_img"];
$g_text = htmlspecialchars($_POST["g_text"]);
$g_category = $_POST["g_category"];
$g_score = $_POST["g_score"];
$g_sys_req = htmlspecialchars($_POST["g_sys_req"]);
$sorgu = "UPDATE games SET g_name='$g_name',g_img='$g_img',g_text='$g_text',g_category='$g_category',g_score='$g_score',g_sys_req='$g_sys_req'
WHERE g_id=$g_id";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc){
    header("location:List_Game.php");
}else{
    echo "Sorun var";
}
?>