<?php
session_start();
if($_SESSION["username"]!="Admin") header("location: ../../index.php");
require_once("../functions.php");
$baglanti = baglan();
$an_subject = htmlspecialchars($_POST["an_subject"]);
$an_text = htmlspecialchars($_POST["an_text"]);
$an_id=$_POST["an_id"];
$sorgu = "UPDATE announcement SET an_subject='$an_subject',an_text='$an_text' WHERE an_id=$an_id";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc){
    header("location:List_Announcement.php");
}else{
    echo "Sorun var";
}
?>