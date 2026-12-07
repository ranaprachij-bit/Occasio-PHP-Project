<?php
require_once "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Occasio | Premium Event Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><span class="brand-dot"></span> OCCASIO</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#events">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#process">Process</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#testimonials">Reviews</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
<?php if (isset($_SESSION["user_id"])): ?>
        <li class="nav-item"><a class="nav-link" href="details.php">My Booking</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
<?php else: ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<?php endif; ?>
        <li class="nav-item ms-lg-2"><a class="btn btn-dark" href="booking.php">Book Event</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="form-section"><div class="container"><div class="form-card mx-auto">
<div class="text-center"><p class="eyebrow">ACCOUNT</p><h1>Login</h1><p>Login before booking an event.</p></div>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = strtolower(trim($_POST["email"]));
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id,name,email,password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];
        header("Location: index.php");
        exit;
    } else {
        echo '<div class="alert alert-danger">Invalid email or password. Please register first.</div>';
    }
}
?>
<form method="post">
<div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
<div class="mb-4"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <a href="forgotpassword.php" class="text-decoration-none small">Forgot Password?</a>
    </div>
</div>
<button class="btn btn-dark w-100">Login</button>
</form>
<p class="text-center mt-4">New user? <a href="register.php">Register</a></p>
</div></div></section>

<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <h3><span class="brand-dot"></span> OCCASIO</h3>
        <p class="text-white-50">Extraordinary events, thoughtfully planned and beautifully executed.</p>
      </div>
      <div class="col-6 col-lg-2">
        <h6>Pages</h6>
        <a href="index.php">Home</a>
        <a href="contact.php">Contact Us</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      </div>
      <div class="col-lg-5">
        <h6>Contact</h6>
        <p class="text-white-50">Bandra Kurla Complex, Mumbai</p>
        <p class="text-white-50">+91 98765 43210</p>
        <p class="text-white-50">hello@occasioevents.com</p>
      </div>
    </div>
    <hr class="border-secondary">
    <p class="text-white-50 mb-0">© 2026 Occasio Events. All rights reserved.</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
