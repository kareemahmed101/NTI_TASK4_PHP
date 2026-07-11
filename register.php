<?php
session_start();
if(isset($_SESSION["email"]))
    {header("location:dashboard.php");
exit;
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row vh-100 justify-content-center align-items-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body p-4">

                    <h2 class="text-center mb-4">Register</h2>
                    
<?php if(isset($_SESSION["error"])): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                
                                    <li><?php echo $_SESSION["error"]; ?></li>
                            </ul>
                        </div>
                    <?php 
                unset($_SESSION["error"]);
                endif; ?>
    
                    <form method="POST" action="index.php">

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input
                                name="name"
                                type="text"
                                class="form-control"
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input
                                name="email"
                                type="email"
                                class="form-control"
                              
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input
                                name="password"
                                type="password"
                                class="form-control"
                            >
 <div class="mb-3">
    <label class="form-label">Username</label>
    <input name="username" type="text" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Phone Number</label>
    <input name="phone" type="text" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Facebook URL</label>
    <input name="facebook" type="url" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Twitter URL</label>
    <input name="twitter" type="url" class="form-control">
</div>

<div class="mb-3">
    <label class="form-label">Instagram URL</label>
    <input name="instagram" type="url" class="form-control">
</div>
                        <button type="submit" name="submit" class="btn btn-success w-100">
                            Register
                        </button>

                    </form>

                    <p class="text-center mt-3">
                        Already have an account?
                        <a href="login.php">Login</a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>



