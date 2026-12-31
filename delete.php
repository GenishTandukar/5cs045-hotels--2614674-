<?php
require 'cofig.php';
$stmt = $pdo->prepare('DELETE FROM `exam_hotels` WHERE id = ?');
$stmt->execute([$_GET['id']]);
header('Location: index.php');
exit;