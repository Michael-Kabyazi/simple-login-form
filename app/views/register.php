<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
<h2>User Registration</h2>
<form action="../controllers/AuthController.php" method="POST">
    <input type="text" name="username" placeholder="Enter username" required><br><br>
    <input type="password" name="password" placeholder="Enter password" required><br><br>
    <label>Select Role:</label>
    <select name="role" required>
        <option value="">--Select Role--</option>
        <option value="doctor">Doctor</option>
        <option value="patient">Patient</option>
    </select><br><br>
    <button type="submit" name="register">Register</button>
</form>
<br>
<a href="login.php">Already have an account? Login</a>
</body>
</html>