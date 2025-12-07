<?php
session_start();
if($_SESSION["username"]!="Admin") header("location: ../../index.php");
require_once("../functions.php");
$baglanti = baglan();
$g_id = $_GET["id"];

$islem = "DELETE FROM likes WHERE l_g_id=$g_id";  /*Deletes the likes on game article's comments.*/
$sonuc = mysqli_query($baglanti,$islem);

$islem = "DELETE FROM comments WHERE c_g_id=$g_id";  /*Deletes the game article's comments.*/
$sonuc = mysqli_query($baglanti,$islem);

$islem = "DELETE FROM games WHERE g_id=$g_id";  /*Finally deletes the game article.*/
$sonuc = mysqli_query($baglanti,$islem);
if($sonuc)  header("location:List_Game.php");
else echo 'Başarısız';
?>