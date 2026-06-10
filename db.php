<?php

$host = "localhost";
$user = "DATABASE_USERNAME";
$pass = "DATABASE_PASSWORD";
$dbname = "DATABASE_NAME";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Veritabani baglanti hatasi");
}

?>