<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: admin_login.php");
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container center">
<h2>Admin Orders</h2>

<?php
$total = $conn->query(
 "SELECT SUM(total) as t FROM orders"
)->fetch_assoc()['t'];
echo "<h3>Total Sales: Ksh $total</h3>";

$result = $conn->query(
 "SELECT * FROM orders ORDER BY id DESC"
);

while($row = $result->fetch_assoc()){
 echo "
 <div class='card'>
  <b>{$row['name']}</b><br>
  {$row['phone']}<br>
  {$row['location']}<br>
  Total: Ksh {$row['total']}<br>
  Status: {$row['status']}<br><br>
  <a href='complete.php?id={$row['id']}'><button>Complete</button></a>
  <a href='delete.php?id={$row['id']}'><button>Delete</button></a>
 </div><br>";
}
?>
</div>

</body>
</html>
