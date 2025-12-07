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
$g_name = htmlspecialchars($_POST["g_name"]);
$g_img = $_POST["g_img"];
$g_text = htmlspecialchars($_POST["g_text"]);
$g_category = $_POST["g_category"];
$g_score = $_POST["g_score"];
$g_sys_req = htmlspecialchars($_POST["g_sys_req"]);

$baglanti = baglan();
$sorgu = "INSERT INTO games (g_name, g_img, g_text, g_category, g_score, g_sys_req) 
VALUES ('$g_name','$g_img','$g_text','$g_category','$g_score','$g_sys_req')";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc)
{
    header("location:List_Game.php");
}
else
{
    echo '<div class="message_tab"><h1>Sorun var</h1></div>';
}
footer_part($company_name);
?>