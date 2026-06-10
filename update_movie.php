<?php

session_start();
include("db.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$id = $_POST["id"];
$title = $_POST["title"];
$type = $_POST["type"];
$genre = $_POST["genre"];
$release_year = $_POST["release_year"];
$status = $_POST["status"];
$rating = $_POST["rating"];
$note = $_POST["note"];

if ($rating < 1 || $rating > 10) {
    die("Puan 1 ile 10 arasında olmalıdır.");
}

$sql = "UPDATE movies SET
title='$title',
type='$type',
genre='$genre',
release_year='$release_year',
status='$status',
rating='$rating',
note='$note'
WHERE id='$id'
AND user_id='$user_id'";

mysqli_query($conn, $sql);

header("Location: dashboard.php");
exit();
?>