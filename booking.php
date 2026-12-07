<?php
session_start(); // Session start karna zaruri hai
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

<section class="form-section"><div class="container"><div class="form-card booking-form mx-auto">
<div class="text-center"><p class="eyebrow">BOOK YOUR EVENT</p><h1>Book Event</h1><p>Fill in your event details.</p></div>
<?php
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
$selected = isset($_GET["event"]) ? htmlspecialchars($_GET["event"]) : "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $eventType = $_POST["event_type"];
    $eventDate = $_POST["event_date"];
    $guests = (int)$_POST["guests"];
    $city = trim($_POST["city"]);
    $budget = $_POST["budget"];
    $requirements = trim($_POST["requirements"]);

    $bookingId = "OC" . time() . rand(10,99);
    $stmt = $conn->prepare("INSERT INTO bookings (booking_id,user_id,event_type,event_date,guests,city,budget,requirements,status) VALUES (?,?,?,?,?,?,?,?,'Payment Pending')");
    $stmt->bind_param("sisissss", $bookingId, $_SESSION["user_id"], $eventType, $eventDate, $guests, $city, $budget, $requirements);

    if ($stmt->execute()) {
        $_SESSION["booking_id"] = $bookingId;
        header("Location: venue.php"); // Updated: Ab direct venue.php par jayega
        exit;
    } else {
        echo '<div class="alert alert-danger">Unable to create booking. Please try again.</div>';
    }
}
?>
<form method="post">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Event Type</label>
<select name="event_type" class="form-select" required>
<option value="">Select Event</option>
<?php foreach (["Birthday Parties","Weddings","Concerts","Conferences","Engagements","Corporate Events"] as $event): ?>
<option <?= $selected === $event ? "selected" : "" ?>><?= $event ?></option>
<?php endforeach; ?>
</select></div>
<div class="col-md-6"><label class="form-label">Event Date</label><input type="date" name="event_date" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Number of Guests</label><input type="number" name="guests" class="form-control" min="1" required></div>
<div class="col-md-6"><label class="form-label">City</label><input type="text" name="city" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Budget</label>
<select name="budget" class="form-select" required>
<option value="">Select Budget</option><option>Below ₹50,000</option><option>₹50,000 – ₹1,00,000</option><option>₹1,00,000 – ₹5,00,000</option><option>Above ₹5,00,000</option>
</select></div>
<div class="col-12"><label class="form-label">Requirements</label><textarea name="requirements" class="form-control" rows="5" required></textarea></div>
<div class="col-12"><button class="btn btn-dark w-100">Select Venue & Customization</button></div>
</div>
</form>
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