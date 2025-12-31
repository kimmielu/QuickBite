<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Admin</title>
</head>
<body>

<div class="container">
<h2>Admin Orders</h2>

<?php
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
while($row = $result->fetch_assoc()){
 echo "<div class='card'>
 <b>{$row['name']}</b><br>
 {$row['phone']}<br>
 {$row['location']}<br>
 Items: {$row['items']}<br>
 Total: Ksh {$row['total']}<br>
 Status: {$row['status']}<br>
 <a href='complete.php?id={$row['id']}'><button>Mark Complete</button></a>
 <a href='delete.php?id={$row['id']}'><button>Delete</button></a>
 </div><br>";
}
?>
</div>
</body>
</html>
