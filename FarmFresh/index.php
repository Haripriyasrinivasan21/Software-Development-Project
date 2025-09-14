<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farm Fresh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Farm Fresh</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="tips.php">Farming Tips</a></li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php if ($_SESSION['user']['role'] == 'buyer'): ?>
                            <li class="nav-item"><a class="nav-link" href="buyer/dashboard.php">Buyer Dashboard</a></li>
                        <?php elseif ($_SESSION['user']['role'] == 'seller'): ?>
                            <li class="nav-item"><a class="nav-link" href="seller/dashboard.php">Seller Dashboard</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <header class="jumbotron bg-success text-white text-center py-5">
        <h1>Welcome to Farm Fresh</h1>
        <p>Your trusted platform connecting Farmers and Buyers!</p>
        <a href="register.php" class="btn btn-warning">Join Now</a>
    </header>

    <section class="container py-5">
        <h2 class="text-center text-success">Our Services</h2>
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <img src="https://img.freepik.com/premium-photo/person-choosing-organic-fruits-vegetables-vibrant-farmers-market-healthy-lifestyle-option_163305-326990.jpg" class="prod-img2 card-img-top" alt="Buyer">
                    <div class="card-body">
                        <h5 class="card-title">For Buyers</h5>
                        <p class="card-text">Browse farm products and order fresh items directly from farmers. Experience the best selection of organic and fresh produce.</p>
                        <a href="register.php" class="btn btn-success">Join as Buyer</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <img src="https://www.eatright.org/-/media/images/eatright-articles/eatright-article-feature-images/knowyourfarmerknowtheirfarm_600x450.jpg?as=0&w=967&rev=87b68122e209433fa243128a9ab2d8f4&hash=86E6B83F431DB710119D2AA2A4C84FCF" class="prod-img2 card-img-top" alt="Seller">
                    <div class="card-body">
                        <h5 class="card-title">For Sellers</h5>
                        <p class="card-text">List and manage your farm products to connect with buyers. Expand your reach and increase your sales through our platform.</p>
                        <a href="register.php" class="btn btn-success">Join as Seller</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container py-5 bg-light">
        <h2 class="text-center text-success">Farming Tips</h2>
        <p class="text-center">Enhance your farming practices with our expert tips. Learn new techniques and stay updated with the best farming practices.</p>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Soil Health</h5>
                        <p class="card-text">Learn about maintaining healthy soil for better crop yields. Tips on organic fertilizers and soil management.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Water Management</h5>
                        <p class="card-text">Efficient water usage is key to successful farming. Learn about irrigation systems and water-saving techniques.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Pest Control</h5>
                        <p class="card-text">Discover eco-friendly pest control methods and how to protect your crops from harmful insects.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="tips.php" class="btn btn-warning">View All Farming Tips</a>
        </div>
    </section>

    <section class="bg-success text-white text-center py-5">
        <h3>Get Started with Farm Fresh Today!</h3>
        <p>Whether you're a buyer looking for fresh produce or a seller looking to expand your market, Farm Fresh is the place for you.</p>
        <a href="register.php" class="btn btn-warning">Join Now</a>
    </section>

    <footer class="bg-dark text-white text-center py-3">
        &copy; 2024 Farm Fresh. All Rights Reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
