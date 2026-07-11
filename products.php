<?php
session_start();
if(!isset($_SESSION["email"]))
{
    header("location:login.php");
    exit;
}

$products = [

    "Laptop" => [
        "price" => "25000",
        "img" => "./imgs/laap.webp",
        "desc" => "Powerful Laptop"
    ],

    "Phone" => [
        "price" => "25000",
        "img" => "./imgs/download.webp",
        "desc" => "Smart Phone"
    ],

    "Headphone" => [
        "price" => "25000",
        "img" => "./imgs/shopping2.webp",
        "desc" => "Wireless Headphone"
    ],

    "Keyboard" => [
        "price" => "25000",
        "img" => "./imgs/shopping.webp",
        "desc" => "Gaming Keyboard"
    ],

    "Mouse" => [
        "price" => "25000",
        "img" => "./imgs/mouse.webp",
        "desc" => "Gaming Mouse"
    ],

    "Monitor" => [
        "price" => "25000",
        "img" => "./imgs/FullHDMonitor.avif",
        "desc" => "Full HD Monitor"
    ]

];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="home.php">My Store</a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="home.php">Home</a>
            <a class="nav-link active" href="products.php">All Products</a>
            <a class="nav-link" href="dashboard.php">Account</a>
            <a href="logout.php" class="btn btn-danger">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">

    <h2 class="text-center mb-4">
        All Products
    </h2>

    <div class="row">

        <?php foreach($products as $product => $values): ?>

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow">

                    <img
                        src="<?php echo $values['img']; ?>"
                        class="card-img-top"
                        height="250"
                    >

                    <div class="card-body">

                        <h5 class="card-title">
                            <?php echo $product; ?>
                        </h5>

                        <p class="card-text">
                            <?php echo $values['desc']; ?>
                        </p>

                        <h6 class="text-success">
                            <?php echo $values['price']; ?> EGP
                        </h6>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>