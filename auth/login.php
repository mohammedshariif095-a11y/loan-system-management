<?php 
require_once 'login.auth.php'
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login || Loen System</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1d2671, #c33764);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-box {
            background: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .login-title {
            text-align: center;
            font-weight: bold;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .login-subtitle {
            text-align: center;
            font-size: 0.95rem;
            margin-bottom: 25px;
            color: #555;
        }

        .btn-primary {
            background-color: #1d2671;
            border-color: #1d2671;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #c33764;
            border-color: #c33764;
        }

        .form-label {
            font-weight: 500;
        }

        .text-center small a {
            color: #1d2671;
            text-decoration: none;
        }

        .text-center small a:hover {
            text-decoration: underline;
            color: #c33764;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h3 class="login-title">Loen System</h3>
    <p class="login-subtitle">Sign Up to your account</p>

    <form action="login.php" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="username" name="username" id="username" class="form-control" placeholder="Enter Username" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
        </div>

        
        <button type="submit" name="submit" class="btn btn-primary w-100">Sign Up</button>
        <!-- Forgot Password Added (Only Addition) -->
        <div class="text-end mb-3">
            <small><a href="forgot-password.php">Forgot Password?</a></small>
        </div>

    </form>

    <div class="text-center mt-3">
        <small>Don't have an account? <a href="signup.php">Register</a></small>
    </div>
</div>

</body>
</html>
