<?php
session_start();
if(!isset($_SESSION["loggedin"])) header("location: ../../index.php");
require_once("../functions.php");
$baglanti = baglan();
$l_c_id = $_GET["id"];
$l_username = $_SESSION["username"];

$sorgu = "SELECT * FROM likes WHERE l_c_id=$l_c_id AND l_username='$l_username'";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc)
    $satir = mysqli_fetch_assoc($sonuc);
$go_back = $satir["l_g_id"];
$l_id = $satir["l_id"];

$islem = "DELETE FROM likes WHERE l_id=$l_id";
$sonuc = mysqli_query($baglanti,$islem);
if($sonuc)  header("location:../../pages/Show_Game.php?id=$go_back");
else echo 'Başarısız';
?>