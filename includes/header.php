<?php
require_once 'includes/config/database.php';
require_once 'includes/functions/functions.php';
start_session_if_not_started();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C.Tech - Project Materials</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <!-- Top Bar -->
        <div class="top-bar bg-dark text-white py-2">
            <div class="container">
                <div class="row">
                    <div class="col-md-6">
                        <span><i class="fas fa-envelope me-2"></i>info@ctech.com</span>
                        <span class="ms-3"><i class="fas fa-phone me-2"></i>+234 123 456 7890</span>
                    </div>
                    <div class="col-md-6 text-end">
                        <?php if (is_logged_in()): ?>
                            <a href="account.php" class="text-white me-3"><i class="fas fa-user me-1"></i>My Account</a>
                            <a href="logout.php" class="text-white"><i class="fas fa-sign-out-alt me-1"></i>Logout</a>
                        <?php else: ?>
                            <a href="login.php" class="text-white me-3"><i class="fas fa-sign-in-alt me-1"></i>Login</a>
                            <a href="register.php" class="text-white"><i class="fas fa-user-plus me-1"></i>Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <div class="main-header py-3">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <a href="index.php" class="logo">
                            <h1 class="m-0 text-orangered fw-bold"><span class="text-darkblue">C.</span>Tech</h1>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <form action="search.php" method="GET" class="search-form">
                            <div class="input-group">
                                <input type="text" name="keyword" class="form-control" placeholder="Search for project materials...">
                                <button type="submit" class="btn btn-secondary"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="cart.php" class="cart-icon position-relative">
                            <i class="fas fa-shopping-cart fa-2x text-orangered"></i>
                            <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                                <span class="badge bg-orangered position-absolute top-0 start-100 translate-middle rounded-pill">
                                    <?php echo count($_SESSION['cart']); ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-black">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                Categories
                            </a>
                            <ul class="dropdown-menu">
                                <?php
                                $categories = get_all_categories();
                                foreach ($categories as $category) {
                                    echo '<li><a class="dropdown-item" href="category.php?id=' . $category['id'] . '">' . $category['name'] . '</a></li>';
                                }
                                ?>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="products.php">All Products</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.php">About Us</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact Us</a>
                        </li>
                    </ul>
                    <?php //if (is_admin()): ?>
                        <!-- <a href="admin/index.php" class="btn btn-sm btn-light ms-2">Admin Panel</a> -->
                    <?php //endif; ?>
                </div>
            </div>
        </nav>
    </header>
    <!-- Main Content -->
    <!-- <main class="py-4"  > -->
        <!-- <div class="container-lg"> -->