<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["booking_id"])) {
    header("Location: booking.php");
    exit;
}

$bookingId = $_SESSION["booking_id"];

// Form submission handler
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $selectedVenue = $_POST["venue_name"] ?? '';
    $selectedFood = $_POST["food_package"] ?? '';
    $selectedGuest = $_POST["special_guest"] ?? '';

    // Booking table me venue, food, aur guest options update karein
    $stmt = $conn->prepare("UPDATE bookings SET venue=?, food_package=?, special_guest=? WHERE booking_id=?");
    $stmt->bind_param("ssss", $selectedVenue, $selectedFood, $selectedGuest, $bookingId);
    
    if ($stmt->execute()) {
        header("Location: payment.php");
        exit;
    } else {
        $errorMsg = "Details save karne me error aaya. Kripya fir se koshish karein.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Occasio | Select Venue, Food & Special Guest</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar -->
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
        <li class="nav-item"><a class="nav-link" href="details.php">My Booking</a></li>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<section class="form-section py-5 mt-5">
  <div class="container">
    <div class="text-center mb-4">
      <p class="eyebrow text-uppercase text-primary fw-bold">CUSTOMIZE YOUR EVENT</p>
      <h1>Select Venue, Food & Superstar Guest</h1>
      <p class="text-muted">Apne event ke liye Ground/Venue, Food Menu aur Superstar Guest chuniyen.</p>
    </div>

    <?php if (isset($errorMsg)): ?>
      <div class="alert alert-danger text-center"><?= $errorMsg ?></div>
    <?php endif; ?>

    <form method="post">
      <!-- 1. SELECT VENUE / GROUND -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
          <h4 class="mb-0"><i class="bi bi-geo-alt-fill me-2"></i>1. Select Venue / Ground</h4>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="venue_name" id="v1" value="Royal Grand Ballroom, Mumbai" required>
                <label class="form-check-label w-100 ms-2" for="v1">
                  <strong>Royal Grand Ballroom</strong><br>
                  <small class="text-muted">Location: BKC, Mumbai</small><br>
                  <span class="badge bg-secondary mt-2">Indoor AC Hall</span>
                </label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="venue_name" id="v2" value="Ocean Breeze Open Ground, Goa">
                <label class="form-check-label w-100 ms-2" for="v2">
                  <strong>Ocean Breeze Lawn</strong><br>
                  <small class="text-muted">Location: Beachfront Ground, Goa</small><br>
                  <span class="badge bg-secondary mt-2">Open Air / Concert Ground</span>
                </label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="venue_name" id="v3" value="Imperial Palace Resort, Udaipur">
                <label class="form-check-label w-100 ms-2" for="v3">
                  <strong>Imperial Palace Resort</strong><br>
                  <small class="text-muted">Location: Palace Road, Udaipur</small><br>
                  <span class="badge bg-secondary mt-2">Heritage Luxury Lawn</span>
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. SELECT FOOD MENU -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
          <h4 class="mb-0"><i class="bi bi-egg-fried me-2"></i>2. Select Food Package</h4>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="food_package" id="f1" value="Classic Vegetarian Buffet" required>
                <label class="form-check-label w-100 ms-2" for="f1">
                  <strong>Classic Vegetarian Buffet</strong><br>
                  <small class="text-muted">Starter, Main Course, Desserts & Beverages</small>
                </label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="food_package" id="f2" value="Premium Multi-Cuisine (Veg & Non-Veg)">
                <label class="form-check-label w-100 ms-2" for="f2">
                  <strong>Premium Multi-Cuisine</strong><br>
                  <small class="text-muted">Indian, Chinese, Continental & Live Food Stalls</small>
                </label>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="food_package" id="f3" value="Royal Gourmet Luxury Feast">
                <label class="form-check-label w-100 ms-2" for="f3">
                  <strong>Royal Gourmet Feast</strong><br>
                  <small class="text-muted">International Chefs, Live Mocktail Bars & Exotic Platters</small>
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. SELECT SUPERSTAR / SPECIAL GUEST -->
      <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
          <h4 class="mb-0"><i class="bi bi-star-fill me-2"></i>3. Select Superstar / Celebrity Guest</h4>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-3">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="special_guest" id="g1" value="None" checked>
                <label class="form-check-label w-100 ms-2" for="g1">
                  <strong>No Celebrity Guest</strong><br>
                  <small class="text-muted">Standard Event Setup</small>
                </label>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="special_guest" id="g2" value="Arijit Singh (Live Concert / Performance)">
                <label class="form-check-label w-100 ms-2" for="g2">
                  <strong>Arijit Singh</strong><br>
                  <small class="text-muted">Live Musical Performance</small>
                </label>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="special_guest" id="g3" value="Shah Rukh Khan (Chief Guest / Appearance)">
                <label class="form-check-label w-100 ms-2" for="g3">
                  <strong>Shah Rukh Khan</strong><br>
                  <small class="text-muted">Special Guest Appearance</small>
                </label>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-check custom-option card p-3 h-100">
                <input class="form-check-input" type="radio" name="special_guest" id="g4" value="Kapil Sharma (Comedy Show)">
                <label class="form-check-label w-100 ms-2" for="g4">
                  <strong>Kapil Sharma</strong><br>
                  <small class="text-muted">Comedy & Entertainment Night</small>
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- SUBMIT BUTTON -->
      <div class="text-center mt-4">
        <button type="submit" class="btn btn-dark btn-lg px-5">Proceed to Payment <i class="bi bi-arrow-right ms-2"></i></button>
      </div>
    </form>
  </div>
</section>

<!-- Footer -->
<footer class="footer mt-5">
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
      </div>
      <div class="col-lg-5">
        <h6>Contact</h6>
        <p class="text-white-50">Bandra Kurla Complex, Mumbai</p>
        <p class="text-white-50">+91 98765 43210</p>
      </div>
    </div>
    <hr class="border-secondary">
    <p class="text-white-50 mb-0">© 2026 Occasio Events. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>