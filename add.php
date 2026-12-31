<?php
require 'connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO Hotels (hotel_name, prices) VALUES (?, ?)');
    $stmt->execute([$_POST['hotel_name'], $_POST['prices']]);
    header('Location: index.php');
    exit;
}
?>
<link rel="stylesheet" href="style.css">
<h1>Add Hotels</h1>
<form method="post">
  <input name="Hotels" placeholder="hotels" maxlength="1000" required>
  <input name="prices" type="number" min="1" max="100000" placeholder="prices" required>
  <button>Save</button>
</form>
<a href="index.php">Back</a>
