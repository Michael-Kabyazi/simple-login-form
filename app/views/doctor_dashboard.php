<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'doctor'){
    header("Location: login.php");
    exit();
}
?>
<h1>Welcome Doctor: <?php echo $_SESSION['user']['username']; ?></h1>
<p>Registration No: <?php echo $_SESSION['user']['registration_no']; ?></p>
<a href="logout.php">Logout</a>