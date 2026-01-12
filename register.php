<link rel="stylesheet" href="css/style.css">
<?php
include "db.php";

if(isset($_POST['register'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $type = $_POST['type'];
    $status = $_POST['status'];

    $sql = "INSERT INTO users VALUES(NULL,'$fname','$lname','$gender','$username',
    '$password','$phone','$email','','$type','$status')";

    mysqli_query($conn, $sql);
    echo "Registered successfully";
}
?>

<form method="post">
First name: <input type="text" name="fname" required><br>
Last name: <input type="text" name="lname" required><br>
Gender: <select name="gender"><option>Male</option><option>Female</option></select><br>
Username: <input type="text" name="username" required><br>
Password: <input type="password" name="password" required><br>
Phone: <input type="text" name="phone"><br>
Email: <input type="email" name="email"><br>
User type: <select name="type"><option>Admin</option><option>Teacher</option></select><br>
Status: <select name="status"><option>Active</option><option>Not active</option></select><br>
<button name="register">Register</button>
</form>