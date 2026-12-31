<?php
require 'connect.php';
$hotels = $pdo->query('SELECT * FROM exam_cities')->fetchAll();
?>
<link rel="stylesheet" href="style.css">
<h1>Hotels</h1>
<a class="btn" href="add.php">Add Hotels</a>
<table>
  <tr><th>hotel_name</th><th>price</th><th>city_id</th></tr>
  <?php foreach ($hotel_name as $m): ?>
  <tr>
    <td><?= htmlspecialchars($m['hotel_name']) ?></td>
    <td><?= $m['price'] ?></td>
    <td>
      <a href="edit.php?id=<?= $m['hotel_name'] ?>">Edit</a>
      <form class="inline" method="post" action="delete.php">
        <input type="hidden" name="id" value="<?= $m['hotel_name'] ?>">
        <button>Delete</button>
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

