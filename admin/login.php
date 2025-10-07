<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="icon" type="image/x-icon" href="../img/logo2.png">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.rtl.min.css">
    <style>
        body {
            background-color: #c0c0c0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .login-container h5 {
            font-weight: bold;
            margin-bottom: 20px;
        }
        .login-container .form-control {
            border-radius: 20px;
        }
        .login-container .btn {
            border-radius: 20px;
        }
        .text-danger {
            font-size: 0.9rem;
        }
    </style>
</head>
<!-- minlength="8" -->
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="login-container mt-5">
                
                <h5 class="text-center">FOR ADMIN</h5>
                <form method="POST" action="login_check.php">
                    <div class="mb-3">
                        <input type="text" name="username" class="form-control" required placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" required placeholder="Password" >
                    </div>
                    <?php 
                    if (isset($_SESSION["Error"])) {
                        echo "<div class='text-danger mb-3'>";
                        echo $_SESSION["Error"];
                        echo "</div>";
                        unset($_SESSION["Error"]);
                    }
                    ?>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary" type="submit" name="submit">Login</button>
                        <a class="btn btn-secondary" href="../index.php">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
