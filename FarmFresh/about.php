<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Farm Fresh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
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

<div class="container py-5">
    <h1 class="text-center text-success">About Us</h1>
    <div class="row mt-4">
        <div class="col-md-6">
            <img src="assets/images/farmfresh.png" alt="Farm Fresh" class="img-fluid rounded">
        </div>
        <div class="col-md-6">
            <p>
                Farm Fresh is more than just a platform – it's a movement to connect local farmers with customers looking for high-quality, fresh produce. Our mission is simple: to empower farmers, support local agriculture, and provide consumers with easy access to fresh, sustainable farm products.
            </p>
            <p>
                Founded with the vision of transforming the agricultural supply chain, we provide a space where farmers can list their products and where customers can browse and order directly from the farm. By cutting out the middlemen, we offer fresher products at better prices.
            </p>
            <h2 class="text-success">Our Mission</h2>
            <p>
                At Farm Fresh, our mission is to provide farmers with the tools they need to succeed and connect them directly to consumers who care about where their food comes from. We believe in building a transparent, fair, and sustainable food system that supports local farmers and promotes healthy eating.
            </p>
            <h2 class="text-success">Our Vision</h2>
            <p>
                Our vision is to become the leading platform for farm-to-table services, where consumers can easily access and purchase farm-fresh goods directly from trusted sellers. We aim to encourage healthier, more sustainable eating habits and provide a marketplace for farmers to thrive.
            </p>
        </div>
    </div>

    

    <div class="row mt-5">
    <div class="col-md-6">
        <h2 class="text-success">Our Services</h2>
        <p>
            We provide an online platform that allows customers to browse fresh farm products and order them directly from the farm. Our services include:
        </p>
        <ul class="list-unstyled">
            <li>Farm-fresh vegetables and fruits</li>
            <li>Farm-to-table delivery services</li>
            <li>Product reviews and farmer profiles</li>
            <li>Educational resources about farming and sustainability</li>
            <li>Exclusive deals and promotions for our members</li>
        </ul>
        <h2 class="text-success">Join the Farm Fresh Community</h2>
            <p>
                At Farm Fresh, we believe in the power of community. Whether you're a farmer looking to showcase your produce or a consumer eager to eat healthier and support local businesses, we welcome you to join us.
            </p>
            <a href="register.php" class="btn btn-warning btn-lg">Join Now</a>
    </div>
    <div class="col-md-6">
        <img src="assets/images/services.jpg" alt="Our Services" class="img-fluid rounded">
    </div>
</div>


    <div class="row mt-5">
        <div class="col-md-12 text-center">
            
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center py-3">
    &copy; 2024 Farm Fresh. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
