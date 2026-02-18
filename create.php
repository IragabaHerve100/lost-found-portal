<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="register-container">
    <h2>Create Account</h2>

    <form action="create_process.php" method="post">
        
        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="tel" placeholder="Enter phone number" required>

            <label>Username</label>
            <input type="text" name="username" placeholder="Enter username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <label>Verify Password</label>
            <input type="password" name="verify_password" placeholder="Confirm password" required>
        </div>

        <input type="submit" value="Create Account" class="btn">
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>
