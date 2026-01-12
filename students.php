<?php
include "session.php";
include "db.php";

/* ===== ADD STUDENT ===== */
if(isset($_POST['add_student'])){

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $age        = $_POST['age'];
    $gender     = $_POST['gender'];
    $class      = $_POST['class'];
    $parent     = $_POST['parent_name'];
    $phone      = $_POST['parent_phone'];

    // Insert first (id auto increment)
    $sql = "INSERT INTO students 
    (first_name, last_name, age, gender, class, parent_name, parent_phone)
    VALUES 
    ('$first_name','$last_name','$age','$gender','$class','$parent','$phone')";

    mysqli_query($conn,$sql);

    // Hel ID-ga ugu dambeeya
    $last_id = mysqli_insert_id($conn);

    // Samee Student ID isku xigxiga
    $student_id = "S" . str_pad($last_id, 3, "0", STR_PAD_LEFT);

    // Update student_id
    mysqli_query($conn,"UPDATE students 
        SET student_id='$student_id' WHERE id=$last_id");
}
 ?>


<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="header">
    <h2>Manage Students</h2>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>

<div class="main">

<h3>Add New Student</h3>

<form method="POST">
    <input type="text" name="first_name" placeholder="First name" required>
    <input type="text" name="last_name" placeholder="Last name" required>
    <input type="number" name="age" placeholder="Age" required>

    <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option>
        <option>Female</option>
    </select>

    <input type="text" name="class" placeholder="Class (K1, K2...)" required>
    <input type="text" name="parent_name" placeholder="Parent name" required>
    <input type="text" name="parent_phone" placeholder="Parent phone" required>

    <button type="submit" name="add_student">Add Student</button>
</form>

<hr><br>

<h3>Registered Students</h3>

<table>
<tr>
    <th>Student ID</th>
    <th>Name</th>
    <th>Age</th>
    <th>Gender</th>
    <th>Class</th>
    <th>Parent</th>
    <th>Phone</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM students");

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        echo "<tr>";
        echo "<td>".$row['student_id']."</td>";
        echo "<td>".$row['first_name']." ".$row['last_name']."</td>";
        echo "<td>".$row['age']."</td>";
        echo "<td>".$row['gender']."</td>";
        echo "<td>".$row['class']."</td>";
        echo "<td>".$row['parent_name']."</td>";
        echo "<td>".$row['parent_phone']."</td>";
        echo "<td>
            <a class='btn' href='edit_student.php?sid=".$row['student_id']."'>Edit</a>
            <a class='btn delete' href='edit_student.php?delete=".$row['student_id']."'
               onclick=\"return confirm('Are you sure?')\">Delete</a>
        </td>";
        echo "</tr>";
    }
}else{
    echo "<tr><td colspan='8'>No students found</td></tr>";
}
?>

</table>

</div>
</body>
</html>
