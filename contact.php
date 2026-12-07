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
<div class="text-center mb-5"><p class="eyebrow">GET IN TOUCH</p><h1>Contact Us</h1><p>Tell us about your event and our team will contact you.</p></div>
<div class="row g-4">
<div class="col-lg-5"><div class="form-card h-100">
<h2>Let's plan something <span class="text-primary">extraordinary.</span></h2>
<p class="text-muted">Our team is ready to help with weddings, birthdays, concerts, conferences and corporate events.</p>
<div class="contact-item"><i class="bi bi-geo-alt-fill"></i><div><strong>Visit Us</strong><br>Bandra Kurla Complex, Mumbai</div></div>
<div class="contact-item"><i class="bi bi-telephone-fill"></i><div><strong>Call Us</strong><br>+91 98765 43210</div></div>
<div class="contact-item"><i class="bi bi-envelope-fill"></i><div><strong>Email</strong><br>hello@occasioevents.com</div></div>
<div class="contact-item"><i class="bi bi-clock-fill"></i><div><strong>Working Hours</strong><br>Monday – Saturday, 10 AM – 7 PM</div></div>
</div></div>
<div class="col-lg-7"><div class="form-card"><h2>Send Us a Message</h2>
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name=trim($_POST["name"]); $email=trim($_POST["email"]); $phone=trim($_POST["phone"]);
    $event=trim($_POST["event_type"]); $message=trim($_POST["message"]);
    $stmt=$conn->prepare("INSERT INTO contact_messages(name,email,phone,event_type,message) VALUES(?,?,?,?,?)");
    $stmt->bind_param("sssss",$name,$email,$phone,$event,$message);
    if($stmt->execute()) echo '<div class="alert alert-success mt-3">Thank you! Your message has been sent successfully.</div>';
    else echo '<div class="alert alert-danger mt-3">Unable to send your message.</div>';
}
?>
<form method="post" class="mt-4">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Phone</label><input type="tel" name="phone" class="form-control" required></div>
<div class="col-md-6"><label class="form-label">Event Type</label><select name="event_type" class="form-select" required><option value="">Select</option><option>Wedding</option><option>Birthday</option><option>Concert</option><option>Conference</option><option>Corporate Event</option></select></div>
<div class="col-12"><label class="form-label">Message</label><textarea name="message" class="form-control" rows="6" required></textarea></div>
<div class="col-12"><button class="btn btn-dark w-100">Send Message</button></div>
</div></form>
</div></div></div>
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
