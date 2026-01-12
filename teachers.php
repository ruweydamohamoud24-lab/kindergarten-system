<link rel="stylesheet" href="css/style.css">
<?php
include "session.php";
include "db.php";

/* DELETE */
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM teachers WHERE teacher_id=$id");
    header("Location: teachers.php");
}

/* UPDATE */
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $name  = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "UPDATE teachers 
        SET full_name='$name', email='$email', phone='$phone'
        WHERE teacher_id=$id");

    header("Location: teachers.php");
}

/* EDIT DATA */
$edit = false;
if (isset($_GET['edit'])) {
    $edit = true;
    $id = $_GET['edit'];
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM teachers WHERE teacher_id=$id"));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Teachers</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<h2>👩‍🏫 Manage Teachers</h2>

<form method="post">
    <input type="hidden" name="id" value="<?php echo $edit ? $row['teacher_id'] : ''; ?>">
    <input type="text" name="full_name" placeholder="Full Name" required
           value="<?php echo $edit ? $row['full_name'] : ''; ?>">
    <input type="email" name="email" placeholder="Email"
           value="<?php echo $edit ? $row['email'] : ''; ?>">
    <input type="text" name="phone" placeholder="Phone"
           value="<?php echo $edit ? $row['phone'] : ''; ?>">

    <?php if ($edit) { ?>
        <button name="update">Update</button>
    <?php } else { ?>
        <button name="add">Add</button>
    <?php } ?>
</form>

<?php
if (isset($_POST['add'])) {
    mysqli_query($conn, "INSERT INTO teachers (full_name,email,phone)
    VALUES ('$_POST[full_name]','$_POST[email]','$_POST[phone]')");
}
?>

<table border="1" cellpadding="10">
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM teachers");
while ($t = mysqli_fetch_assoc($result)) {
?>
<tr>
<td><?php echo $t['teacher_id']; ?></td>
<td><?php echo $t['full_name']; ?></td>
<td><?php echo $t['email']; ?></td>
<td><?php echo $t['phone']; ?></td>
<td>
<a href="teachers.php?edit=<?php echo $t['teacher_id']; ?>">✏️ Edit</a> |
<a href="teachers.php?delete=<?php echo $t['teacher_id']; ?>"
   onclick="return confirm('Delete this teacher?')">🗑 Delete</a>
</td>
</tr>
<?php } ?>
</table>

<a href="dashboard.php">⬅ Back</a>
</body>
</html>
