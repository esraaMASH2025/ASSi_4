<?php
$mysqli = new mysqli("localhost", "root", "", "news_db");
if ($mysqli->connect_error) {
    die("فشل الاتصال: " . $mysqli->connect_error);
}
session_start();
?>

