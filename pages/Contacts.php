<?php
require_once("../tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "../images/demo/backgrounds/background1.png";
$page = "page_contacts";
$dir_check="../";
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);
?>

<div class="message_tab">
    <h3>Admin's Contacts:</h3>
    <p>
        <ul>
            <li><img src="../images/demo/gallery/phone.png" alt="Phone:"><span class="info">0541 962 8170</span></li>
            <li><img src="../images/demo/gallery/e_mail.png" alt="E-mail:"><span class="info">berkednmz2003@gmail.com</span></li>
        </ul>
        <div class="clearfix"></div>
    </p>
</div>

<?php
footer_part($company_name);
?>