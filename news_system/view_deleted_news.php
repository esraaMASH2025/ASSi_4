<?php
include "config.php";
$res = $mysqli->query("SELECT news.*, categories.name AS cname FROM news 
                       JOIN categories ON news.category_id=categories.id 
                       WHERE status='deleted'");
?>
<!DOCTYPE html>
<html>
<head>
<title>الأخبار المحذوفة</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h3>🗑 الأخبار المحذوفة</h3>
<table class="table table-dark table-striped">
<tr>
  <th>#</th><th>العنوان</th><th>الفئة</th><th>التفاصيل</th><th>صورة</th>
</tr>
<?php while ($row = $res->fetch_assoc()) { ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['title'] ?></td>
  <td><?= $row['cname'] ?></td>
  <td><?= $row['details'] ?></td>
  <td><?php if($row['image']) echo "<img src='uploads/".$row['image']."' width='80'>"; ?></td>
</tr>
<?php } ?>
</table>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


