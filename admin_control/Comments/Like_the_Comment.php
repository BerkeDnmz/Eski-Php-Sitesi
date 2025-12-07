<?php
session_start();
if(!isset($_SESSION["loggedin"])) header("location: ../../index.php");
require_once("../../tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "../../images/demo/backgrounds/background2.jpg";
$page = "page_show_game";
$dir_check="../../";
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);

require_once("../functions.php");
$l_c_id = $_GET["id"];
$l_username = htmlspecialchars($_SESSION["username"]);

$baglanti = baglan();
$sorgu = "SELECT * FROM comments WHERE c_id=$l_c_id";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc)
    $satir = mysqli_fetch_assoc($sonuc);
$l_g_id = $satir["c_g_id"];

$sorgu = "INSERT INTO likes (l_g_id, l_c_id, l_username) 
VALUES ('$l_g_id','$l_c_id','$l_username')";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc)
{
    header("location:../../pages/Show_Game.php?id=$l_g_id");
}
else
{
    echo '<div class="message_tab"><h1>Sorun var</h1></div>';
}
footer_part($company_name);
?>