<?php
require_once("../tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "../images/demo/backgrounds/background2.jpg";
$page = "page_show_announcement";
$dir_check="../";
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);

require_once("../admin_control/functions.php");
$baglanti = baglan();
$an_id = $_GET["id"];
$sorgu = "SELECT * FROM announcement WHERE an_id=$an_id";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc){
    $satir = mysqli_fetch_assoc($sonuc);
}

echo'<div class="message_tab">
        <h3>'.$satir["an_subject"].'</h3>
        <p>'.$satir["an_text"].'</p>
    </div>';

footer_part($company_name);
?>