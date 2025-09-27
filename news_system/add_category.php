<?php
include "config.php";
if ($_POST) {
    $name = $_POST['name'];
    $mysqli->query("INSERT INTO categories (name) VALUES ('$name')");
    echo "<div class='alert alert-success'>تمت إضافة الفئة <a href='view_categories.php'>عرض الفئات</a></div>";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>إضافة فئة</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h3>➕ إضافة فئة</h3>
<form method="post" class="w-50">
  <div class="mb-3">
    <label class="form-label">اسم الفئة</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <button type="submit" class="btn btn-primary">حفظ</button>
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>



