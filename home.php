
<?php
session_start();
if(!isset($_SESSION["email"]))
{
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="index.php">My Store</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="home.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="products.php">All Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">Account</a>
                </li>
 <a href="logout.php" class="btn btn-danger">
                Logout
            </a>
            </ul>

        </div>

    </div>
</nav>

<header class="vh-100 d-flex align-items-center justify-content-center text-white"
style="
background:url('./imgs/images.jpg');
background-size:cover;
background-position:center;
">

    <div class="text-center">
        <h1 class="display-3 fw-bold">
            Welcome To Our Store
        </h1>

        <p class="lead">
            Best Products With Best Prices
        </p>
    </div>

</header>
</body>
</html>