<?php

session_start();

include 'config/db.php';

$message="";

if(isset($_POST['login']))
{
    $email=$_POST['email'];
    $password=$_POST['password'];

    $result=mysqli_query(
    $conn,
    "SELECT * FROM users
    WHERE email='$email'"
    );

    $row=mysqli_fetch_assoc($result);

    if(
    $row &&
    password_verify(
    $password,
    $row['password']
    )
    )
    {
        $_SESSION['user']=$row['id'];
        $_SESSION['name']=$row['name'];
        $_SESSION['role']=$row['role'];

        header("Location:dashboard.php");
        exit();
    }
    else
    {
        $message="Invalid Email or Password";
    }
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link
rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="form-container">

<h1 class="center">
📚 Online Book Store
</h1>

<br>

<h2>
User Login
</h2>

<?php
if($message!="")
{
?>
<p style="color:red;text-align:center;">
<?php echo $message; ?>
</p>
<?php
}
?>

<form method="post">

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button name="login">
Login
</button>

</form>

<br>

<div class="center">

<a href="register.php">
Create New Account
</a>

</div>

</div>

</body>

</html>