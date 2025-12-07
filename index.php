<?php
require_once("tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "images/demo/backgrounds/background3.jpg";
$page = "page_home";
$dir_check="";    /*Makes sure all urls starts from root.*/
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);

session_start();

require_once("admin_control/functions.php");

$baglanti = baglan();
$sorgu = "SELECT * FROM announcement ORDER BY an_id DESC LIMIT 4";
$sonuc = mysqli_query($baglanti,$sorgu);
echo '<table id="announcement">';    /*Announcement table, it only shows the newest 4 announcement.*/
echo '<tr><th>Subject</th></tr>';
if($sonuc){
    while($satir=mysqli_fetch_assoc($sonuc))
    {
        echo '<tr><td><a href="pages/Show_Announcement.php?id='.$satir["an_id"].'">'.$satir["an_subject"].'</a></td></tr>';
    }
}
echo "</table>";
echo '<div id="registration"> <table> <tr><th colspan="2">Welcome ';  /*Registration table*/
if(isset($_SESSION["loggedin"]))
{
    echo $_SESSION["username"].'</th></tr>
    <tr class="change_color">
        <td><a href="admin_control/Authentication/logout.php">Logout</a></td>
        <td><a href="admin_control/Authentication/reset-password.php">Reset Password</a></td>
    </tr>';
    if($_SESSION["username"]!="Admin")
        echo '
        <tr>
            <td colspan="2">If you want to change your password you can use reset password. And logout to quit from your account.
            Have a nice day.</td>
        </tr>';
    /*Extra options only the admin gets*/
    else
        echo '
        <tr class="change_color">
            <td><a href="admin_control/Announcement/Add_Announcement.php">Add_Announcement</a></td>
            <td><a href="admin_control/Announcement/List_Announcement.php">List_Announcement</a></td></tr>
        <tr class="change_color">
            <td><a href="admin_control/Games/Add_Game.php">Add Game</a></td>
            <td><a href="admin_control/Games/List_Game.php">List Game</a></td>
        </tr>
        <tr class="change_color">
            <td colspan="2"><a href="admin_control/Authentication/Show_Users.php">Show Users</a></td>
        </tr>';
}
/*Options for Unregistereds*/
else
{
    echo 'Visitor</th></tr>
    <tr class="change_color">
        <td><a href="admin_control/Authentication/register.php">Register</a></td>
        <td><a href="admin_control/Authentication/login.php">Login</a></td>
    </tr>
    <tr><td colspan="2">If you have a account you can login. Or register to create a account.</td></tr>';
    
}
echo '</table> </div>';
?>

    <div class="message_tab">
        <h3>Welcome to my site</h3>
        <p>
            This site's purpose is to introduce people with new games and have a idea about what to expect when they first booted up the game.
            You can start looking games by using the categories or search. You can also login and write your thoughts about that game in it's
            article pages comment section. Have a nice day.
        </p>
    </div>


<?php
footer_part($company_name);
?>