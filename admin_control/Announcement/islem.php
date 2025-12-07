<?php
session_start();
if($_SESSION["username"]!="Admin") header("location: ../../index.php");
require_once("../../tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "../../images/demo/backgrounds/background2.jpg";
$page = "page_admin";
$dir_check="../../";
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);

require_once("../functions.php");
$an_subject = htmlspecialchars($_POST["an_subject"]);
$an_text = htmlspecialchars($_POST["an_text"]);

$baglanti = baglan();
$sorgu = "INSERT INTO announcement (an_subject, an_text) 
VALUES ('$an_subject','$an_text')";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc)
{
    header("location:List_Announcement.php");
}
else
{
    echo '<div class="message_tab"><h1>Sorun var</h1></div>';
}

footer_part($company_name);
?>