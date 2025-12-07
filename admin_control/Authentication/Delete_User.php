<?php
session_start();
if($_SESSION["username"]!="Admin") header("location: ../../index.php");
require_once("../functions.php");
$baglanti = baglan();
$id = $_GET["id"];

$sorgu = "SELECT * FROM users WHERE id=$id";  /*Finds the "will be deleted person's" username using the id.*/
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc)  $satir=mysqli_fetch_assoc($sonuc);
$username = $satir["l_username"];

$islem = "DELETE FROM likes WHERE l_username='$username'";  /*Deletes every like made by them*/
$sonuc = mysqli_query($baglanti,$islem);

$islem = "DELETE FROM comments WHERE c_username='$username'";  /*Deletes every comment made by them*/
$sonuc = mysqli_query($baglanti,$islem);

$islem = "DELETE FROM users WHERE id=$id";  /*Finally deletes the person*/
$sonuc = mysqli_query($baglanti,$islem);

if($sonuc)  header("location:Show_Users.php");
else echo 'Başarısız';
?>