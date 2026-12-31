<?php
require_once "connect.php";
if (isset($_POST['add'])) {

$hotel_name = trim($_POST['hotel_name']);
$price = $_POST['price'];
$cities_id = $_POST['cities_id'];

$stmt = $pdo->prepare('INSERT INTO exam_hotels (hotel_name, price, cities_id) VALUES (?, ?, ?)');
$stmt->execute([$hotel_name, $price, $cities_id]);
header("Location: index.php");
exit; }
?>


<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Add</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="box small">
  <h1>Add</h1>
  <form action="add.php" method="post">
    <input type="text" name="hotel_name" placeholder="Hotel" required>
    <input type="number" step="0.01" name="price" placeholder="Price" required>
    <input type="number" name="cities_id" placeholder="City-ID" required>

    <button type="submit" class="btn" name="add">Save</button>
    <a class="btn red" href="index.php">Cancel</a>
  </form>
</div>
</body>
</html>