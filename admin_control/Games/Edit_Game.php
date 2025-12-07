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
$g_id = $_GET["id"];
$sorgu = "SELECT * FROM games WHERE g_id=$g_id";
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
        <form class="_form" method="POST" action="Update_Game.php">
            <table>
                <tr>
                    <td>ID</td>
                    <td><input type="text" name="g_id" value="'.$satir["g_id"].'"></td>
                </tr>
                <tr>
                    <td>Name</td>
                    <td><input type="text" name="g_name" value="'.$satir["g_name"].'"></td>
                </tr>
                <tr>
                    <td>Image</td>
                    <td><input type="text" name="g_img" value="'.$satir["g_img"].'"></td>
                </tr>
                <tr>
                    <td>Text</td>
                    <td><textarea rows="10" cols="50" name="g_text">'.$satir["g_text"].'</textarea></td>
                </tr>
                <tr>
                    <td>Category</td>
                    <td>
                        <select name="g_category" id="g_category">
                            <option value="Action"'.($satir["g_category"]=="Action" ? "selected":"").'>Action</option>
                            <option value="Puzzle"'.($satir["g_category"]=="Puzzle" ? "selected":"").'>Puzzle</option>
                            <option value="Horror"'.($satir["g_category"]=="Horror" ? "selected":"").'>Horror</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Score</td>
                    <td><input type="text" name="g_score" value="'.$satir["g_score"].'"></td>
                </tr>
                <tr>
                    <td>System Requriements</td>
                    <td><textarea rows="10" cols="50" name="g_sys_req">'.$satir["g_sys_req"].'</textarea></td>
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