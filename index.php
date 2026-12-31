<?php
require __DIR__ . '/connect.php';

$hotels = $pdo->query("SELECT * FROM exam_hotels ORDER BY hotel_id")->fetchAll(PDO::FETCH_ASSOC);
$search   = trim($_GET['q'] ?? '');
$city_id = filter_var($_GET['city'] ?? '', FILTER_VALIDATE_INT);
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'r.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($city_id !== false && $city_id > 0) {
    $where[] = 'r.city_id = :city';
    $params['city'] = $city_id;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM exam_cities r
              INNER JOIN exam_hotels c ON r.city_id = c.city_id';
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Exam</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">Hotels</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="Hotel Name" placeholder="Hotel Name" required>
  <input type="number" name="Price" placeholder="Price" >
  <input type="id" name="City ID" placeholder="City">
  <input type="submit" value="Add">
</form>

<table id="table">
  <tr>
    <th>hotel_id</th>
    <th>hotel_name</th>
    <th>price</th>
    <th>city_id</th>
  </tr>
  <?php foreach ($hotels as $hotel): ?>
  <tr>
    <td><?= htmlspecialchars($hotel['hotel_id']) ?></td>
    <td><?= htmlspecialchars($hotel['hotel_name']) ?></td>
    <td><?= htmlspecialchars($hotel['price']) ?></td>
    <td><?= htmlspecialchars($hotel['city_id']) ?></td>
    <td>
      <a href="edit.php?id=<?= urlencode($hotel['hotel_id']) ?>">Edit</a>
      <form method="post" action="delete.php" style="display:inline"
            onsubmit="return confirm('Delete this hotel?')">
        <input type="hidden" name="id" value="<?= htmlspecialchars($hotel['hotel_id']) ?>">
        <input type="submit" value="Delete">
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>