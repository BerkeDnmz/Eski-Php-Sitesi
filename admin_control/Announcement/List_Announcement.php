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
$sorgu = "SELECT * FROM announcement ORDER BY an_id DESC";
$sonuc = mysqli_query($baglanti,$sorgu);
echo '<table border="1" width="50%">';
echo '<tr><th>ID</th><th>Subject</th><th>Created At</th><th colspan="2">Processes</th></tr>';
if($sonuc){
    while($satir=mysqli_fetch_assoc($sonuc))
    {
        echo 
        '<tr>
            <td>'.$satir["an_id"].'</td> 
            <td><a href="../../pages/Show_Announcement.php?id='.$satir["an_id"].'">'.$satir["an_subject"].'</a></td>
            <td>'.$satir["created_at"].'</td>
            <td><a class="btn_not_sized_edit" href="Edit_Announcement.php?id='.$satir["an_id"].'">Edit</a></td>
            <td><a class="btn_not_sized_delete" href="Delete_Announcement.php?id='.$satir["an_id"].'">Delete</a></td>
        </tr>'; 
    }
}
echo "</table>";

footer_part($company_name);
?>