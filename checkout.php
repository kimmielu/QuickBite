<?php
include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
 <b>QuickBite</b>
 <div>
  <a href="index.html">Home</a>
  <a href="menu.html">Menu</a>
  <a href="cart.html">Cart</a>
 </div>
</nav>

<div class="container">
<h2>Checkout</h2>

<form method="POST">
 <input name="name" placeholder="Full Name" required><br><br>
 <input name="phone" placeholder="Phone Number" required><br><br>
 <input name="location" placeholder="Delivery Location" required><br><br>

 <select name="payment" required>
  <option value="Pay on Delivery">Pay on Delivery</option>
  <option value="MPESA (Simulated)">MPESA (Simulated)</option>
 </select><br><br>

 <input type="hidden" name="items" id="items">
 <input type="hidden" name="total" id="total">
 <button name="submit">Place Order</button>
</form>
</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || [];
document.getElementById("items").value = JSON.stringify(cart);
let total = cart.reduce((sum,i)=>sum + (i.price*i.qty),0);
document.getElementById("total").value = total;
</script>

<?php
if(isset($_POST['submit'])){
 $stmt = $conn->prepare("INSERT INTO orders(name,phone,location,items,total) VALUES(?,?,?,?,?)");
 $stmt->bind_param("ssssi", $_POST['name'], $_POST['phone'], $_POST['location'], $_POST['items'], $_POST['total']);
 $stmt->execute();

 $id = $stmt->insert_id;
 echo "<script>localStorage.clear(); location='receipt.php?id=$id';</script>";
}
?>
</body>
</html>
