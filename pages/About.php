<?php
require_once("../tema.php");
$title = "Half of Game";
$domain_name = "Half Of Game";
$company_name = "Dönmezler Grup";
$background = "../images/demo/backgrounds/background1.png";
$page = "page_about";
$dir_check="../";
head_setup($title,$dir_check,$background);
header_part($page,$domain_name,$dir_check);
?>

<div class="message_tab">
    <p>
        Bu site Berke Dönmez tarafından Web Tasarımı ve Programlama dersi için yapılmıştır. Kodlar başka bir sitenin yapımı
        için alınamaz.
    </p>
</div>

<?php
footer_part($company_name);
?>