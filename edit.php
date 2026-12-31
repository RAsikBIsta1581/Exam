<?php
require __DIR__ . '/connect.php';

$id = $_GET['id'] ?? '';

// Save the changes
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotel_name = trim($_POST['hotel_name'] ?? '');
    $price= $_POST['price'] ?? '';

    if ($hotel_name !== '' && is_numeric($price) && $price >= 0) {
        $stmt = $pdo->prepare("UPDATE exam_hotels SET hotel_name= ?, price = ? WHERE hotel_id = ?");
        $stmt->execute([$hotel_name, $price, $id]);
    }

    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM exam_hotels WHERE hotel_id = ?");
$stmt->execute([$id]);
$hotel = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$hotel) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Hotel</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">Edit Hotel</h1>

<form id="form" method="post" action="edit.php?id=<?= urlencode($hotel['hotel_id']) ?>">
  <input type="text" name="hotel_name" value="<?= htmlspecialchars($hotel['hotel_name']) ?>" required>
  <input type="number" name="price" value="<?= htmlspecialchars($hotel['price']) ?>">
  <input type="submit" value="Save changes">
  <a href="index.php">Cancel</a>
</form>

</body>
</html>