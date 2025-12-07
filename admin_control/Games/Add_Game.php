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
?>

<form class="_form" method="POST" action="islem.php">
    <table>
        <tr>
            <td>Name</td>
            <td><input type="text" name="g_name"></td>
        </tr>
        <tr>
            <td>Image</td>
            <td><input type="text" name="g_img"></td>
        </tr>
        <tr>
            <td>Text</td>
            <td><textarea rows="10" cols="50" name="g_text"></textarea></td>
        </tr>
        <tr>
            <td>Category</td>
            <td>
                <select name="g_category" id="g_category">
                    <option value="Action">Action</option>
                    <option value="Puzzle">Puzzle</option>
                    <option value="Horror">Horror</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Score</td>
            <td><input type="text" name="g_score"></td>
        </tr>
        <tr>
            <td>System Requriements</td>
            <td><textarea rows="10" cols="50" name="g_sys_req"></textarea></td>
        </tr>
        <tr>
            <td></td>
            <td><input class="btn" type="submit" name="gonder" value="Submit"></td>
        </tr>
    </table>
</form>

<?php
footer_part($company_name);
?>