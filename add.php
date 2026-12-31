<?php
require __DIR__ . '/connect.php';

$errors = [];
$id = [];
$sql = [];
$hotel_name = [];
$price = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hotel_name  = trim($_POST['hotel_name'] ?? '');
    $price = $_POST['price'] ?? '';}

    if (!$errors) {
        try {
            $sql = $pdo->prepare(
                'INSERT INTO exam_hotels (hotel_name, price, city_id)
                VALUES (:hotel_name, :price, :city_id)'
            );
            $sql->execute([
                'hotel_name'       => $hotel_name,
                'price'        => $price,
                'city_id'      => $id
             ]);
            header('Location: index.php');
            exit;
        }
        catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); 
            }
    }
}
$hotels = $pdo->query(
    'SELECT hotel_id, hotel_name FROM exam_hotels ORDER BY hotel_name'
)->fetchAll();

$hotel_name = 'Add hotel_name';
$submit = 'Add hotel_name';
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Add Hotel</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">Add Hotel</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="Hotel Name" placeholder="Hotel Name" required>
  <input type="number" name="Price" placeholder="Price" >
  <input type="id" name="City ID" placeholder="City">
  <input type="submit" value="Add">
</form>

</body>
</html>