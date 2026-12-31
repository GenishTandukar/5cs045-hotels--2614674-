<?php
require 'connect.php';
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_hotels SET hotel_name = ?, price = ?, hotel_id = ? WHERE id = ?');
    $stmt->execute([trim($_POST['hotel_name']), $_POST['price'], $_POST['hotel_id'], $id]);
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM `exam_hotels` WHERE id = ?');
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) { exit('Not found.'); }
$categories = $pdo->query('SELECT * FROM senis')->fetchAll();
?>


<!DOCTYPE html>
<html>
<head><meta charset="utf-8">
<title>Edit</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box small">
  <h1>Edit</h1>
  <form method="post">
    <input type="text" name="hotel_name" value="<?= htmlspecialchars($row['hotel_name']) ?>" required>
    <input type="number" step="0.01" name="price" value="<?= $row['price'] ?>" required>
    <input type="number" name="hotel_id" value="<?= $row['hotel_id'] ?>" required>
    <button type="submit" class="btn">Save</button>
    <a class="btn red" href="index.php">Cancel</a>
  </form>
</div>
</body>
</html>