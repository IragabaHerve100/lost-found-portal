<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="login-container">
    <h2>Login</h2>
    <form action="login_process.php" method="post">
        
        <div class="form-group">
            <label>Phone Number</label>
            <input type="tel" name="tel" placeholder="Enter phone number" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>
        </div>

        <input type="submit" value="Login" class="btn">
    </form><br><br>
    
    <p>dont have an account  <a href="create.php" class='b'>create an account</a></p>
</div>

</body>
</html>
