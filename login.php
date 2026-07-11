<?php
session_start();
$users = $_SESSION["users"] ?? [];
if(isset($_SESSION["email"]))
    {
header("location:dashboard.php");
exit;

    }

    if(isset($_POST["submit"]))
        {
            $email=$_POST["email"];
            $pass=$_POST["password"];
            foreach($users as $user)
          {if($user["email"]===$email&&$user["password"]===$pass)
                {
                    $_SESSION["email"]=$email;
                    $_SESSION["name"]=$user["name"];
                    header("location:dashboard.php");
                    exit;
                }
                
                }
                header("location:login.php");
                exit;
        }
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row vh-100 justify-content-center align-items-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Login</h2>

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input name="email" type="email" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input name="password" type="password" class="form-control">
                        </div>

                        <button name="submit" class="btn btn-primary w-100">
                            Login
                        </button>
                    </form>

                    <p class="text-center mt-3">
                        Don't have an account?
                        <a href="register.php">Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>