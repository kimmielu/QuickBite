<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Receipt</title>
</head>
<body>
<div class="container">
<h2>Order Receipt</h2>

<?php
$id = $_GET['id'];
$order = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
echo "<p><b>Name:</b> {$order['name']}</p>";
echo "<p><b>Phone:</b> {$order['phone']}</p>";
echo "<p><b>Location:</b> {$order['location']}</p>";
echo "<p><b>Items:</b> {$order['items']}</p>";
echo "<p><b>Total:</b> Ksh {$order['total']}</p>";
echo "<p><b>Status:</b> {$order['status']}</p>";
?>
</div>
</body>
</html>
