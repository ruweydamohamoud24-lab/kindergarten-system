<?php
include "session.php";
include "db.php";

/* ===== DELETE STUDENT ===== */
if(isset($_GET['delete'])){
    $sid = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM students WHERE student_id='$sid'");

    header("Location: students.php");
    exit();
}

/* ===== GET STUDENT DATA ===== */
if(isset($_GET['sid'])){
    $sid = $_GET['sid'];

    $result = mysqli_query($conn,"SELECT * FROM students WHERE student_id='$sid'");
    $row = mysqli_fetch_assoc($result);
}

/* ===== UPDATE STUDENT ===== */
if(isset($_POST['update_student'])){
    $sid    = $_POST['student_id'];
    $fname  = $_POST['first_name'];
    $lname  = $_POST['last_name'];
    $age    = $_POST['age'];
    $gender = $_POST['gender'];
    $class  = $_POST['class'];
    $parent = $_POST['parent_name'];
    $phone  = $_POST['parent_phone'];

    mysqli_query($conn,"UPDATE students SET
        first_name='$fname',
        last_name='$lname',
        age='$age',
        gender='$gender',
        class='$class',
        parent_name='$parent',
        parent_phone='$phone'
        WHERE student_id='$sid'
    ");

    header("Location: students.php");
    exit();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h3>Edit Student</h3>

<form method="POST">
    <input type="hidden" name="student_id" value="<?php echo $row['student_id']; ?>">

    <input type="text" name="first_name" value="<?php echo $row['first_name']; ?>" required>
    <input type="text" name="last_name" value="<?php echo $row['last_name']; ?>" required>
    <input type="number" name="age" value="<?php echo $row['age']; ?>" required>

    <select name="gender">
        <option <?php if($row['gender']=="Male") echo "selected"; ?>>Male</option>
        <option <?php if($row['gender']=="Female") echo "selected"; ?>>Female</option>
    </select>

    <input type="text" name="class" value="<?php echo $row['class']; ?>" required>
    <input type="text" name="parent_name" value="<?php echo $row['parent_name']; ?>" required>
    <input type="text" name="parent_phone" value="<?php echo $row['parent_phone']; ?>" required>

    <button type="submit" name="update_student">Update</button>

    <a href="edit_student.php?delete=<?php echo $row['student_id']; ?>"
       onclick="return confirm('Ma hubtaa inaad tirtirayso ardaygan?')"
       style="color:red;">Delete Student</a>
</form>

</body>
</html>
