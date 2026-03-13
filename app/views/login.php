<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
<h2>Login</h2>
<form action="../controllers/AuthController.php" method="POST">
    <input type="text" name="registration_no" placeholder="Enter Registration Number" required><br><br>
    <input type="password" name="password" placeholder="Enter Password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>
<br>
<a href="register.php">Don't have an account? Register</a>
</body>
</html>