<?php
session_start();
if($_SESSION["username"]!="Admin") header("location: ../../index.php");
require_once("../functions.php");
$baglanti = baglan();
$an_id = $_GET["id"];
$islem = "DELETE FROM announcement WHERE an_id=$an_id";
$sonuc = mysqli_query($baglanti,$islem);
if($sonuc)  header("location:List_Announcement.php");
else echo 'Başarısız';
?>