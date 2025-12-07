<?php
function baglan(){
    $baglanti = mysqli_connect("localhost","root","","my_site_db");
    if (!$baglanti) {
        die("Connection failed: " . mysqli_connect_error());
    }
    return $baglanti;
}
?>