<?php
include "db.php";

if(isset($_GET['id'])){
 $id = intval($_GET['id']);
 $conn->query("UPDATE orders SET status='Completed' WHERE id=$id");
}

header("Location: admin.php");
exit;
?>
