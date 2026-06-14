<?php

session_start();

include '../config/db.php';

$result=mysqli_query(
$conn,
"SELECT
orders.id,
users.name,
books.title,
orders.quantity
FROM orders
JOIN users
ON orders.user_id = users.id
JOIN books
ON orders.book_id = books.id"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Order Management</title>

<link
rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<div class="navbar">

<a href="dashboard.php">
Admin Dashboard
</a>

<a href="users.php">
Manage Users
</a>

<a href="orders.php">
View Orders
</a>

<a href="../dashboard.php">
User Dashboard
</a>

<a href="../logout.php">
Logout
</a>

</div>

<div class="container">

<h1>
📦 Order Management
</h1>

<div class="section-box">

<h2>
All Orders
</h2>

<table>

<tr>

<th>Order ID</th>
<th>Customer</th>
<th>Book Name</th>
<th>Quantity</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
<?php echo $row['title']; ?>
</td>

<td>
<?php echo $row['quantity']; ?>
</td>

</tr>

<?php
}
?>

</table>

</div>

<br>

<a
href="dashboard.php"
class="btn">

⬅ Back To Admin Dashboard

</a>

</div>

</body>

</html>