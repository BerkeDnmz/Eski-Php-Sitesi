<?php
require_once("../tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "../images/demo/backgrounds/background2.jpg";
$page = "page_announcements";
$dir_check="../";
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);

require_once("../admin_control/functions.php");
$baglanti = baglan();
$sorgu = "SELECT * FROM announcement ORDER BY an_id DESC";
$sonuc = mysqli_query($baglanti,$sorgu);
echo '<table border="1" width="50%">';
echo '<tr><th>Subject</th><th>Created At</th></tr>';
if($sonuc){
    while($satir=mysqli_fetch_assoc($sonuc))
    {
        echo 
        '<tr class="centered">
            <td><a href="Show_Announcement.php?id='.$satir["an_id"].'">'.$satir["an_subject"].'</a></td>
            <td>'.$satir["created_at"].'</td>
        </tr>'; 
    }
}
echo "</table>";

footer_part($company_name);
?>