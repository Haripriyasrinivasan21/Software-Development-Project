<?php
session_start();
include 'db.php';
$error = '';

if (isset($_SESSION['user']) && isset($_SESSION['user']['role'])) {
    if ($_SESSION['user']['role'] === 'buyer') {
        header("Location: buyer/dashboard.php");
        exit;
    } elseif ($_SESSION['user']['role'] === 'seller') {
        header("Location: seller/dashboard.php");
        exit;
    } else {
        header("Location: login.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $password, $role);

    if ($stmt->execute()) {
        header("Location: login.php");
    } else {
        $error = "Registration failed. Please try again.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Farm Fresh</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                    <li class="nav-item"><a class="nav-link " href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link " href="tips.php">Farming Tips</a></li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php if ($_SESSION['user']['role'] == 'buyer'): ?>
                            <li class="nav-item"><a class="nav-link" href="buyer/dashboard.php">Buyer Dashboard</a></li>
                        <?php elseif ($_SESSION['user']['role'] == 'seller'): ?>
                            <li class="nav-item"><a class="nav-link" href="seller/dashboard.php">Seller Dashboard</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link " href="login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link active" href="register.php">Register</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="text-center text-success">Register</h2>
        <p class="text-center mt-3" style="width: 60%; margin: auto">
            Join our community at Farm Fresh! Whether you're a buyer looking for fresh, farm-to-table produce or a seller wanting to reach more customers, we’ve got you covered. Choose your role below and start your journey with us today.
        </p>

        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <?php if ($error): ?><div class="alert alert-danger"><?= $error; ?></div><?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label for="fullname" class="form-label">Full Name</label>
                        <input type="text" name="fullname" id="fullname" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Select Your Role</label>
                        <select name="role" id="role" class="form-select">
                            <option value="buyer">Buyer</option>
                            <option value="seller">Seller</option>
                        </select>
                    </div>

                    <div class="mt-4">
                        <h5 class="text-center text-success">Why Register?</h5>
                        <div class="row mt-3">
                            <div class="col-md-6 text-center">
                                <div class="p-3 border rounded shadow-sm bg-light">
                                    <i class="fas fa-shopping-cart fa-3x text-success"></i>
                                    <h6 class="mt-2 text-success">For Buyers</h6>
                                    <p class="text-muted">
                                        Access fresh, farm-to-table produce directly from local farms. Enjoy great prices and support sustainability.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6 text-center">
                                <div class="p-3 border rounded shadow-sm bg-light">
                                    <i class="fas fa-leaf fa-3x text-success"></i>
                                    <h6 class="mt-2 text-success">For Sellers</h6>
                                    <p class="text-muted">
                                        List your products, manage your inventory, and connect with buyers using our easy-to-use platform.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <button type="submit" class="btn btn-success w-100">Register</button>
                </form>

                <div class="mt-4 text-center">
                    <p>Already registered? <a href="login.php" class="text-success">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>