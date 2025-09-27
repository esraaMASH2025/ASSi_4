<?php
include "config.php";
$id = $_GET['id'];
$res = $mysqli->query("SELECT * FROM news WHERE id=$id");
$news = $res->fetch_assoc();

if ($_POST) {
    $title = $_POST['title'];
    $details = $_POST['details'];
    $cat = $_POST['category'];
    $image = $news['image'];

    if (!empty($_FILES['image']['name'])) {
        $image = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$image);
    }

    $mysqli->query("UPDATE news SET title='$title', details='$details', category_id='$cat', image='$image' WHERE id=$id");
    header("Location: view_news.php");
}
$cats = $mysqli->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
<title>تعديل خبر</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h3>✏ تعديل خبر</h3>
<form method="post" enctype="multipart/form-data" class="w-75">
  <div class="mb-3">
    <label class="form-label">العنوان</label>
    <input type="text" name="title" class="form-control" value="<?= $news['title'] ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">التفاصيل</label>
    <textarea name="details" class="form-control"><?= $news['details'] ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">الفئة</label>
    <select name="category" class="form-select">
      <?php while($c = $cats->fetch_assoc()) { ?>
        <option value="<?= $c['id'] ?>" <?= ($c['id']==$news['category_id'])?"selected":"" ?>>
          <?= $c['name'] ?>
        </option>
      <?php } ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">الصورة</label>
    <input type="file" name="image" class="form-control">
  </div>
  <button type="submit" class="btn btn-success">تعديل</button>
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

