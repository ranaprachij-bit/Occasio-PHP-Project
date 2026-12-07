<?php
require_once "db.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $comments = isset($_POST['comments']) ? trim($_POST['comments']) : '';
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

    if ($rating < 1 || $rating > 5 || empty($comments)) {
        $error = "Please provide a valid rating and comment.";
    } else {
        $stmt = $conn->prepare("INSERT INTO feedback (user_id, rating, comments) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $rating, $comments);

        if ($stmt->execute()) {
            $message = "Thank you! Your feedback has been submitted successfully.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Feedback | Occasio Premium Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; }
        .star-rating input { display: none; }
        .star-rating label { font-size: 2rem; color: #ccc; cursor: pointer; padding: 0 5px; }
        .star-rating input:checked ~ label,
        .star-rating label:hover,
        .star-rating label:hover ~ label { color: #ffc107; }
    </style>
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
        <li class="nav-item"><a class="nav-link" href="index.php#testimonials">Reviews</a></li>
        <li class="nav-item"><a class="nav-link active" href="feedback.php">Feedback</a></li>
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

<div class="container" style="margin-top: 120px; margin-bottom: 60px;">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0 p-4">
                <h3 class="fw-bold mb-3">Share Your Feedback</h3>
                <p class="text-muted">We value your review to improve our event experience.</p>

                <?php if (!empty($message)): ?>
                    <div class="alert alert-success"><?= $message ?></div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST" action="feedback.php">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Rating</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" required /><label for="star5" title="5 stars">★</label>
                            <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="4 stars">★</label>
                            <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="3 stars">★</label>
                            <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="2 stars">★</label>
                            <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="1 star">★</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="comments" class="form-label fw-bold">Comments / Experience</label>
                        <textarea class="form-control" id="comments" name="comments" rows="4" placeholder="Write your experience..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Submit Feedback</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
  <div class="container">
    <p class="text-white-50 mb-0">© 2026 Occasio Events. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>