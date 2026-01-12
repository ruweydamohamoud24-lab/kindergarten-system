<?php
include "session.php";
include "db.php";

/* COUNTS */
$students = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students")
)['total'] ?? 0;

$teachers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM teachers")
)['total'] ?? 0;

$classes = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM classes")
)['total'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kindergarten Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h2>🌈 Kindergarten Dashboard</h2>
    <div>
        Welcome <b><?php echo $_SESSION['user']; ?></b> |
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- MAIN -->
<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h3>Menu</h3>
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="students.php">👧👦 Students</a>
        <a href="teachers.php">👩‍🏫 Teachers</a>
        <a href="classes.php">🏫 Classes</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- CONTENT -->
    <div class="main">
        <h2>Welcome to Kindergarten Management System</h2>
        <p>Manage students, teachers and classes easily.</p>

        <div class="cards">
            <a href="students.php" class="card">
                <h1>👧👦</h1>
                <p>Students</p>
                <h2><?php echo $students; ?></h2>
            </a>

            <a href="teachers.php" class="card">
                <h1>👩‍🏫</h1>
                <p>Teachers</p>
                <h2><?php echo $teachers; ?></h2>
            </a>

            <a href="classes.php" class="card">
                <h1>🏫</h1>
                <p>Classes</p>
                <h2><?php echo $classes; ?></h2>
            </a>
        </div>
    </div>

</div>

</body>
</html>
