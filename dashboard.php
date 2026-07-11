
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
    <title>Account</title>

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
                    <a class="nav-link active" href="dashboard.php">Account</a>
                </li>
 <a href="logout.php" class="btn btn-danger">
                Logout
            </a>
            </ul>

        </div>

    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">My Account</h3>
        </div>

        <div class="card-body">

    <h4 class="mb-4">
        Welcome, <?php echo $_SESSION["name"]; ?>
    </h4>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <tr>
                <th width="30%">Username</th>
                <td><?php echo $_SESSION["name"]; ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?php echo $_SESSION["email"]; ?></td>
            </tr>

            <tr>
                <th>Phone Number</th>
                <td><?php echo $_SESSION["phone"]; ?></td>
            </tr>

            <tr>
                <th>Facebook</th>
                <td>
                    <a href="<?php echo $_SESSION["facebook"]; ?>" target="_blank">
                        Facebook Profile
                    </a>
                </td>
            </tr>

            <tr>
                <th>Twitter</th>
                <td>
                    <a href="<?php echo $_SESSION["twitter"]; ?>" target="_blank">
                        Twitter Profile
                    </a>
                </td>
            </tr>

            <tr>
                <th>Instagram</th>
                <td>
                    <a href="<?php echo $_SESSION["instagram"]; ?>" target="_blank">
                        Instagram Profile
                    </a>
                </td>
            </tr>

        </table>

    </div>

</div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>