<?php
require 'connect.php';
$id = $_GET['id'] ?? 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE exam_cities SET hotel_name = ?, prices = ? WHERE city_id = ?');
    $stmt->execute([$_POST['title'], $_POST['rating'], $id]);
    header('Location: index.php');
    exit;
}
$stmt = $pdo->prepare('SELECT * FROM np03cs4s240151 WHERE movieID = ?');
$stmt->execute([$id]);
$m = $stmt->fetch();
if (!$m) exit('Movie not found');
?>
<link rel="stylesheet" href="style.css">
<h1>Edit hotel_name</h1>
<form method="post">
  <input name="hotel_name" maxlength="100" value="<?= htmlspecialchars($m['Hotel']) ?>" required>
  <input name="prices" type="number" min="1" max="5" value="<?= $m['rating'] ?>" required>
  <button>Save</button>
</form>
<a href="index.php">Back</a>
