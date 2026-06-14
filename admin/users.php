<?php

session_start();

include '../config/db.php';

if(isset($_GET['delete']))
{
    $id=$_GET['delete'];

    mysqli_query(
    $conn,
    "DELETE FROM users WHERE id=$id"
    );

    header("Location:users.php");
    exit();
}

$result=mysqli_query(
$conn,
"SELECT * FROM users"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Manage Users</title>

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
👥 User Management
</h1>

<div class="section-box">

<h2>
Registered Users
</h2>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Action</th>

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
<?php echo $row['email']; ?>
</td>

<td>
<?php echo ucfirst($row['role']); ?>
</td>

<td>

<a
class="btn"
href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this user?')">

Delete

</a>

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