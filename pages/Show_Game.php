<?php
session_start();
require_once("../tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "../images/demo/backgrounds/background4.jpg";
$page = "page_show_game";
$dir_check="../";
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);

require_once("../admin_control/functions.php");
$baglanti = baglan();
$g_id = $_GET["id"];
$sorgu = "SELECT * FROM games WHERE g_id=$g_id";
$sonuc = mysqli_query($baglanti,$sorgu);
if($sonuc){
    $satir = mysqli_fetch_assoc($sonuc);
}

/*Game Article*/
$article_text = nl2br($satir["g_text"]);
$sys_req = nl2br($satir["g_sys_req"]);
echo'<div class="game_article">
    <h3>'.$satir["g_name"].'</h3>
    <img src="../images/demo/games_img/'.$satir["g_img"].'">
    <p>'.$article_text.'</p>
    <h3 class="sys_req">System Requirements:</h3>
    <p>'.$sys_req.'</p>
</div>';

/*Write comment part. Will only appear if you logged in.*/
if(isset($_SESSION["loggedin"])) echo
'<form class="_form" method="POST" action="../admin_control/Comments/islem.php">
    <table>
        <tr>
            <td><input type="hidden" name="c_g_id" value="'.$g_id.'"></td>
        </tr>
        <tr>
            <td><input type="hidden" name="c_username" value="'.$_SESSION["username"].'"></td>
        </tr>
        <tr>
            <td>Comment:</td>
            <td><textarea rows="10" cols="50" name="c_text"></textarea></td>
            <td><p>Comments which contains bad language will be deleted by Admin.</p></td>
        </tr>
        <tr>
            <td></td>
            <td><input class="btn_blue_theme" type="submit" name="gonder" value="Submit"></td>
        </tr>
    </table>
</form>';

/*Comment section*/
$sorgu = "SELECT * FROM comments WHERE c_g_id=$g_id";
$sonuc = mysqli_query($baglanti,$sorgu);
echo '<table class="comment_section">';
if($sonuc)
    while($satir=mysqli_fetch_assoc($sonuc))
    {
        echo '<tr><td>'.$satir["c_username"].'</td><td></td></tr>
              <tr><td class="look_small">'.$satir["created_at"].'</td><td></td></tr>
              <tr><td>'.$satir["c_text"].'</td><td></td></tr>';
        if(isset($_SESSION["loggedin"]))
        {
            $Un = "";  $d = "";
            $username = $_SESSION["username"];  $l_c_id = $satir["c_id"];
            $sorgu2 = "SELECT * FROM likes WHERE l_c_id=$l_c_id AND l_username='$username'";
            $sonuc2 = mysqli_query($baglanti,$sorgu2);
            if($sonuc2)
                while($satir2=mysqli_fetch_assoc($sonuc2))
                {
                    $Un = "Un";
                    $d = "d";
                    break;
                }
        echo  '<tr><td><a class="btn_blue_theme btn_roundy" href="../admin_control/Comments/'.$Un.'Like_the_Comment.php?id='.$satir["c_id"].'">Like'.$d.'';
        }
        else echo  '<tr><td><a class="btn_blue_theme" href="../admin_control/Authentication/Login.php">Like';
        $c_id = $satir["c_id"];
        $amount_of_likes = 0;
        $sorgu2 = "SELECT * FROM likes WHERE l_c_id=$c_id";
        $sonuc2 = mysqli_query($baglanti,$sorgu2);
        if($sonuc2)
            while($satir2=mysqli_fetch_assoc($sonuc2))
                $amount_of_likes++;
        echo    '('.$amount_of_likes.')</a></td><td>';
        if(isset($_SESSION["loggedin"]))
        if($_SESSION["username"]==$satir["c_username"] || $_SESSION["username"]=="Admin")  /*If comment belongs to the user they can delete it*/
          echo '<a class="btn_blue_theme_delete btn_roundy" href="../admin_control/Comments/Delete_the_Comment.php?id='.$satir["c_id"].'">Delete</a>';
        echo '</td></tr><tr><td></td><td></td></tr>';
    }
echo '</table>';
footer_part($company_name);
?>