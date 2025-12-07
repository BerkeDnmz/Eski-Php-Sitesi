<?php
require_once("../tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "../images/demo/backgrounds/background4.jpg";
$page = "page_search";
$dir_check="../";
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);

require_once("../admin_control/functions.php");
$baglanti = baglan();
$search = $_GET['search'];
$sorgu = "SELECT * FROM games WHERE g_name LIKE '%$search%' ORDER BY g_id DESC";
$sonuc = mysqli_query($baglanti,$sorgu);
echo '<table class="centered">';

if(mysqli_num_rows($sonuc) > 0){
    while($satir=mysqli_fetch_assoc($sonuc))
    {
        echo 
        '<tr>
            <td><a href="Show_Game.php?id='.$satir["g_id"].'"><img src="../images/demo/games_img/'.$satir["g_img"].'"></a></td> 
            <td><a href="Show_Game.php?id='.$satir["g_id"].'">'.$satir["g_name"].'</a></td>
            <td>'.$satir["g_category"].'</td>
            <td>'.$satir["g_score"].'/100</td>
            <td>'.$satir["created_at"].'</td>
        </tr>'; 
    }
}
else echo '<tr><td class="no_results">No results</td></tr>';
echo "</table>";

footer_part($company_name);
?>