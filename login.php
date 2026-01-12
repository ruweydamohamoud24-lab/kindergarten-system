<?php
session_start();
include "db.php";

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND status='Active'");
    $user = mysqli_fetch_assoc($q);

    if($user && password_verify($p, $user['password'])){
        $_SESSION['user'] = $user['username'];

        if(isset($_POST['remember'])){
            setcookie("user", $u, time()+86400*30);
        }

        header("Location: dashboard.php");
    } else {
        $error = "Wrong username or password";
    }
}

if(isset($_GET['expired'])){
    $error = "Your session expired. Please login again.";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="center">

<form method="post">
<h2>🔐 Login</h2>

<?php if(isset($error)){ ?>
<div class="alert"><?= $error ?></div>
<?php } ?>

<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<label>
<input type="checkbox" name="remember"> Remember me
</label>

<button name="login">Login</button>

<p style="text-align:center;margin-top:10px;">
<a href="register.php">Create account</a>
</p>

</form>

</div>

</body>
</html>