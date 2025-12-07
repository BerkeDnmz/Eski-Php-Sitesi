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
$an_id = $_GET["id"];
$sorgu = "SELECT * FROM announcement WHERE an_id=$an_id";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc){
    $satir = mysqli_fetch_assoc($sonuc);
}

echo'
<!DOCTYPE html>
<html>
    <head>

    </head>
    <body>
        <form class="_form" method="POST" action="Update_Announcement.php">
            <table>
                <tr>
                    <td><input type="hidden" name="an_id" value="'.$satir["an_id"].'"></td>
                </tr>
                <tr>
                    <td>Subject</td>
                    <td><input type="text" name="an_subject" value="'.$satir["an_subject"].'"></td>
                </tr>
                <tr>
                    <td>Text</td>
                    <td><textarea rows="10" cols="50" name="an_text">'.$satir["an_text"].'</textarea></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input class="btn" type="submit" name="gonder" value="Save the Changes"></td>
                </tr>
            </table>
        </form>
    </body>
</html>';

footer_part($company_name);
?>