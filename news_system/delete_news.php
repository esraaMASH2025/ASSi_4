<?php
include "config.php";
$id = $_GET['id'];
$mysqli->query("UPDATE news SET status='deleted' WHERE id=$id");
header("Location: view_news.php");
?>



