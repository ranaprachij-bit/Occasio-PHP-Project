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

<section class="form-section"><div class="container">
<?php
if (!isset($_SESSION["user_id"])) { header("Location: login.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id=? ORDER BY id DESC LIMIT 1");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
?>
<?php if (!$booking): ?>
<div class="text-center"><h1>No booking found.</h1><a class="btn btn-dark" href="booking.php">Book Event</a></div>
<?php else: ?>
<div class="text-center mb-4">
<div class="success-icon"><i class="bi bi-check-lg"></i></div>
<p class="eyebrow">BOOKING CONFIRMED</p><h1>Thank You for Booking with Occasio</h1>
<p class="text-muted">Your payment has been confirmed. Here are all your event details.</p>
</div>
<div class="booking-details-card mx-auto">
<div class="details-card-header"><div><span class="details-label">BOOKING ID</span><h4><?= htmlspecialchars($booking["booking_id"]) ?></h4></div>
<span class="confirmed-badge"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($booking["status"]) ?></span></div>
<div class="details-grid">
<?php
$items = [
["bi-person-fill","Customer Name",$_SESSION["user_name"]],
["bi-envelope-fill","Email",$_SESSION["user_email"]],
["bi-calendar-event","Event Type",$booking["event_type"]],
["bi-calendar-check","Event Date",$booking["event_date"]],
["bi-people-fill","Number of Guests",$booking["guests"]],
["bi-geo-alt-fill","City",$booking["city"]],
["bi-cash-stack","Budget",$booking["budget"]],
["bi-card-text","Requirements",$booking["requirements"],"detail-full"],
["bi-wallet2","Payment Method",$booking["payment_method"] ?: "Pending"],
["bi-patch-check-fill","Booking Status",$booking["status"],"status-text"]
];
foreach ($items as $item):
$extra = $item[3] ?? "";
?>
<div class="detail-item <?= $extra === "detail-full" ? "detail-full" : "" ?>">
<span><i class="bi <?= $item[0] ?>"></i> <?= $item[1] ?></span>
<strong class="<?= $extra === "status-text" ? "status-text" : "" ?>"><?= htmlspecialchars($item[2]) ?></strong>
</div>
<?php endforeach; ?>
</div>
<div class="details-card-footer"><i class="bi bi-info-circle"></i> Our event team will contact you shortly for the next steps.</div>
<div class="text-center mt-4 mb-4"><a class="btn btn-dark me-2" href="index.php">Back to Home</a><a class="btn btn-outline-dark" href="contact.php">Contact Us</a></div>
</div>
<?php endif; ?>
</div></section>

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
