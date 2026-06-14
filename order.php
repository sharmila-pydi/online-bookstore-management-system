<?php

session_start();

if(!isset($_SESSION['user']))
{
    header("Location:login.php");
    exit();
}

include 'config/db.php';

$message="";

if(isset($_POST['order']))
{
    $user_id=$_SESSION['user'];
    $book_id=$_POST['book'];
    $quantity=$_POST['quantity'];

    mysqli_query(
    $conn,
    "INSERT INTO orders
    (user_id,book_id,quantity)
    VALUES
    ('$user_id','$book_id','$quantity')"
    );

    $message="✅ Order Placed Successfully";
}

$books=mysqli_query(
$conn,
"SELECT * FROM books"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Orders Management</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="navbar">

<a href="dashboard.php">
Dashboard
</a>

<a href="books.php">
Books
</a>

<a href="order.php">
Orders
</a>

<a href="logout.php">
Logout
</a>

</div>

<div class="container">

<h1>🛒 Orders Management</h1>

<?php
if($message!="")
{
?>
<div class="section-box">
<h3><?php echo $message; ?></h3>
</div>
<?php
}
?>

<div class="card">

<h2>Place New Order</h2>

<form method="post">

<select name="book" required>

<option value="">
Select Book
</option>

<?php

while($b=mysqli_fetch_assoc($books))
{
?>

<option value="<?php echo $b['id']; ?>">

<?php echo $b['title']; ?>

</option>

<?php
}
?>

</select>

<input
type="number"
name="quantity"
placeholder="Enter Quantity"
required>

<button name="order">
Place Order
</button>

</form>

</div>

<br>

<div class="section-box">

<h2>📦 My Orders</h2>

<table>

<tr>

<th>Order ID</th>
<th>Book Name</th>
<th>Quantity</th>

</tr>

<?php

$user=$_SESSION['user'];

$result=mysqli_query(
$conn,
"SELECT
orders.id,
books.title,
orders.quantity
FROM orders
JOIN books
ON orders.book_id=books.id
WHERE orders.user_id=$user"
);

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['quantity']; ?></td>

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

⬅ Back To Dashboard

</a>

</div>

</body>

</html>