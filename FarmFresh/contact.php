<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $admin_email = "admin@farmfresh.com";
    $subject = "New Contact Us Message from $name";
    $body = "Name: $name\nEmail: $email\nMessage: $message";
    $headers = "From: $email";

    $success = mail($admin_email, $subject, $body, $headers);
    $feedback = $success ? "Thank you for contacting us, $name! We'll respond to you shortly." : "There was an error. Please try again later.";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Farm Fresh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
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
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="tips.php">Farming Tips</a></li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="text-center text-success mb-5">Contact Us</h1>

        <?php if (!empty($feedback)): ?>
            <div class="alert <?= $success ? 'alert-success' : 'alert-danger'; ?>"><?= $feedback; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <h2>Get in Touch</h2>
                <form method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Your Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Your Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea name="message" id="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Send Message</button>
                </form>
            </div>
            <div class="col-md-2">
            </div>
            <div class="col-md-4">
                <h2 class="text-success">Our Contact Info</h2>
                <p><i class="fas fa-phone-alt text-success"></i> <strong class="text-success">Phone:</strong> +44 24 1234 5678</p>
                <p><i class="fas fa-envelope text-success"></i> <strong class="text-success">Email:</strong> <a href="mailto:admin@farmfresh.com" class="text-success">admin@farmfresh.com</a></p>
                <p><i class="fas fa-map-marker-alt text-success"></i> <strong class="text-success">Address:</strong> 123 Park Road, Coventry, CV1 2LN, West Midlands, England, UK</p>
                <div class="divider my-4"></div>
                <h4 class="text-success">Follow Us</h4>
                <div class="social-icons">
                    <a href="https://facebook.com/" class="text-success me-3"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/" class="text-success me-3"><i class="fab fa-twitter"></i></a>
                    <a href="https://instagram.com/" class="text-success me-3"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>