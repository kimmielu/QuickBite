<?php
include "db.php";

if(!isset($_GET['id'])){
 header("Location: index.html");
 exit;
}

$id = intval($_GET['id']);
$order = $conn->query(
 "SELECT * FROM orders WHERE id=$id"
)->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container receipt-box">
<h2>Order Receipt</h2>

<p><b>Name:</b> <?= $order['name'] ?></p>
<p><b>Phone:</b> <?= $order['phone'] ?></p>
<p><b>Location:</b> <?= $order['location'] ?></p>
<p><b>Total:</b> Ksh <?= $order['total'] ?></p>
<p><b>Status:</b> <?= $order['status'] ?></p>

<a href="index.html"><button>Back Home</button></a>
</div>

</body>
</html>
