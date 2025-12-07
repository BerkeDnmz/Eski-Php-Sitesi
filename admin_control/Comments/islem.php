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
$c_g_id = $_POST["c_g_id"];
$c_username = htmlspecialchars($_POST["c_username"]);
$c_text = htmlspecialchars($_POST["c_text"]);

$baglanti = baglan();
$sorgu = "INSERT INTO comments (c_g_id, c_username, c_text) 
VALUES ('$c_g_id','$c_username','$c_text')";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc)
{
    header("location:../../pages/Show_Game.php?id=$c_g_id");
}
else
{
    echo '<div class="message_tab"><h1>Sorun var</h1></div>';
}
footer_part($company_name);
?>