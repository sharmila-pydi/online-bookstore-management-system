<h1 style="text-align:center;color:#2563eb;">
📚 Online Book Store
</h1>
<?php

include 'config/db.php';

if(isset($_POST['register']))
{
$name=$_POST['name'];
$email=$_POST['email'];

$password=password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$sql="INSERT INTO users
(name,email,password)
VALUES
('$name','$email','$password')";

mysqli_query($conn,$sql);

echo "Registration Successful";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="form-container">

<h2>Create Account</h2>

<form method="post">

<input
type="text"
name="name"
placeholder="Full Name"
required>

<input
type="email"
name="email"
placeholder="Email Address"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button name="register">
Register
</button>

</form>

<br>

<center>
<a href="login.php">
Already have an account?
</a>
</center>

</div>

</body>
</html>