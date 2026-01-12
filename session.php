<link rel="stylesheet" href="css/style.css">
<?php
session_start();

$timeout = 300; // 5 minutes

if(isset($_SESSION['last_activity'])){
    if(time() - $_SESSION['last_activity'] > $timeout){
        session_unset();
        session_destroy();
        header("Location: login.php?expired=1");
        exit();
    }
}
$_SESSION['last_activity'] = time();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}
?>
