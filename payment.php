<?php
require_once "db.php";

if (!isset($_SESSION["user_id"], $_SESSION["booking_id"])) {
    header("Location: booking.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $method = $_POST["payment_method"];
    $bookingId = $_SESSION["booking_id"];
    $amount = 5000.00; // Fixed advance amount

    // 1. Update Bookings Table
    $stmt1 = $conn->prepare("UPDATE bookings SET payment_method=?, status='Confirmed' WHERE booking_id=? AND user_id=?");
    $stmt1->bind_param("ssi", $method, $bookingId, $_SESSION["user_id"]);
    $stmt1->execute();
    $stmt1->close();

    // 2. Insert Entry into Payments Table
    $stmt2 = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_method, payment_status) VALUES (?, ?, ?, 'Success')");
    $stmt2->bind_param("sds", $bookingId, $amount, $method);
    $stmt2->execute();
    $stmt2->close();

    // Redirect to details
    header("Location: details.php");
    exit;
}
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
        <li class="nav-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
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

<section class="form-section"><div class="container"><div class="form-card mx-auto payment-confirm-card" style="margin-top: 100px;">
<div class="payment-icon text-center mb-3"><i class="bi bi-shield-check display-4 text-success"></i></div>
<div class="text-center"><p class="eyebrow">PAYMENT CONFIRMATION</p><h1>Confirm Your Payment</h1><p class="text-muted">Your event details have been received. Please select a payment method and confirm the advance payment to complete your booking.</p></div>
<div class="payment-amount text-center my-3 p-3 bg-light rounded"><span>Event Booking Advance: </span><strong>₹5,000</strong></div>

<form method="post" class="mt-4">
<label class="form-label fw-bold">Select Payment Method</label>
<div class="payment-option mb-2"><input type="radio" name="payment_method" value="UPI" required> <i class="bi bi-phone"></i> <strong>UPI</strong><small class="d-block text-muted ms-4">Google Pay, PhonePe, Paytm, etc.</small></div>
<div class="payment-option mb-2"><input type="radio" name="payment_method" value="Card"> <i class="bi bi-credit-card"></i> <strong>Debit / Credit Card</strong><small class="d-block text-muted ms-4">Secure card payment</small></div>
<div class="payment-option mb-3"><input type="radio" name="payment_method" value="Net Banking"> <i class="bi bi-bank"></i> <strong>Net Banking</strong><small class="d-block text-muted ms-4">All major banks supported</small></div>
<button type="submit" class="btn btn-dark w-100 mt-2"><i class="bi bi-lock-fill"></i> Confirm Payment ₹5,000</button>
</form>
</div></div></section>

<footer class="footer mt-5">
  <div class="container">
    <p class="text-white-50 mb-0">© 2026 Occasio Events. All rights reserved.</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>