<?php
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'patient'){
    header("Location: login.php");
    exit();
}
?>
<h1>Welcome Patient: <?php echo $_SESSION['user']['username']; ?></h1>
<p>Registration No: <?php echo $_SESSION['user']['registration_no']; ?></p>
<a href="logout.php">Logout</a>