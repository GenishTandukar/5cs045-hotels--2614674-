<?php
  require_once "config.php";
  $stmt = $pdo->query("SELECT * FROM `exam_hotels`");
  $rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head><meta charset="utf-8">
<title>exam_hotels</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="box">
  <h1>Hotels</h1>
  <a class="btn" href="add.php">Add</a>
  <table>
    <tr>
      
      <th>Name</th>
      <th>Price</th>
      <th>City-ID</th>
      <th>Action</th>
    </tr>

    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['hotel_name'])?></td>
        <td><?= $r['price'] ?></td>
        <td><?= htmlspecialchars($r['hotel_id']) ?></td>
        
        <td>
          <a class="btn" href="edit.php">Edit</a>
          <a class="btn red" href="delete.php" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
</body>
</html>