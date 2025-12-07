<?php
session_start();
if(!isset($_SESSION["loggedin"])) header("location: ../../index.php");
require_once("../functions.php");
$baglanti = baglan();
$c_id = $_GET["id"];

$sorgu = "SELECT * FROM comments WHERE c_id=$c_id";  /*Finds the game article's id so it can redirect back.*/
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc)
    $satir = mysqli_fetch_assoc($sonuc);
$go_back = $satir["c_g_id"];

$islem = "DELETE FROM likes WHERE l_c_id='$c_id'";  /*Deletes the likes of comment.*/
$sonuc = mysqli_query($baglanti,$islem);

$islem = "DELETE FROM comments WHERE c_id=$c_id";  /*Deletes the comment.*/
$sonuc = mysqli_query($baglanti,$islem);
if($sonuc)  header("location:../../pages/Show_Game.php?id=$go_back");
else echo 'Başarısız';
?>