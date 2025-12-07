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
$baglanti = baglan();
$sorgu = "SELECT * FROM games ORDER BY g_id DESC";
$sonuc = mysqli_query($baglanti,$sorgu);

echo '<table class="centered"><tr><th>ID</th><th>Img</th><th>Name</th><th>Category</th><th>Created At</th><th colspan="2">Processes</th></tr>';
if($sonuc){
    while($satir=mysqli_fetch_assoc($sonuc))
    {
        echo 
        '<tr>
            <td>'.$satir["g_id"].'</td>
            <td><a href="../../pages/Show_Game.php?id='.$satir["g_id"].'"><img src="../../images/demo/games_img/'.$satir["g_img"].'"></a></td> 
            <td><a href="../../pages/Show_Game.php?id='.$satir["g_id"].'">'.$satir["g_name"].'</a></td>
            <td>'.$satir["g_category"].'</td>
            <td>'.$satir["created_at"].'</td>
            <td><a class="btn_not_sized_edit" href="Edit_Game.php?id='.$satir["g_id"].'">Edit</a></td>
            <td><a class="btn_not_sized_delete" href="Delete_Game.php?id='.$satir["g_id"].'">Delete</a></td>
        </tr>'; 
    }
}
echo "</table>";

footer_part($company_name);
?>