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
<style>
  /* Logo styling */
  .brand-logo-icon {
    width: 32px;
    height: 32px;
    vertical-align: middle;
  }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="index.php">
      <!-- Event Management Logo SVG -->
      <svg class="brand-logo-icon" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="40" height="40" rx="10" fill="#0D6EFD"/>
        <path d="M12 14C12 12.8954 12.8954 12 14 12H26C27.1046 12 28 12.8954 28 14V28C28 29.1046 27.1046 30 26 30H14C12.8954 30 12 29.1046 12 28V14Z" stroke="white" stroke-width="2"/>
        <path d="M11 17H29" stroke="white" stroke-width="2"/>
        <path d="M16 10V13" stroke="white" stroke-width="2" stroke-linecap="round"/>
        <path d="M24 10V13" stroke="white" stroke-width="2" stroke-linecap="round"/>
        <circle cx="20" cy="23" r="2" fill="#FFC107"/>
        <path d="M31 9L32.5 12L34 9L31 9Z" fill="#FFC107"/>
      </svg>
      <span>OCCASIO</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#events">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#process">Process</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
<?php if (isset($_SESSION["user_id"])): ?>
        <li class="nav-item"><a class="nav-link" href="details.php">My Booking</a></li>     
           <li class="nav-item"><a class="nav-link" href="venue.php">venue</a></li>

        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
<?php else: ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
<?php endif; ?>
        <li class="nav-item ms-lg-2"><a class="btn btn-dark" href="booking.php">Book Event</a></li>
                        <li class="nav-item"><a class="nav-link" href="admin_login.php">.</a></li>

      </ul>
    </div>
  </div>
</nav>

<div class="page">
<section class="hero">
<div class="container">
<div class="row align-items-center g-5">
<div class="col-lg-6">
<p class="eyebrow">EVENT MANAGEMENT / MUMBAI</p>
<h1>Every occasion,<br><em>orchestrated</em> beautifully.</h1>
<p class="lead">From intimate celebrations to large conferences, Occasio plans, designs and manages memorable events.</p>
<div class="mt-4">
<a class="btn btn-dark btn-lg me-2" href="booking.php"><i class="bi bi-calendar-event"></i> Book Event</a>
<a class="btn btn-outline-dark btn-lg" href="#events">Explore Events</a>
</div>
<div class="row mt-5">
<div class="col-4"><h3>640+</h3><small>Events Delivered</small></div>
<div class="col-4"><h3>7</h3><small>Categories</small></div>
<div class="col-4"><h3>12 yrs</h3><small>Experience</small></div>
</div>
</div>
<div class="col-lg-6">
<img class="hero-img" src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=1000&q=80" alt="Event">
</div>
</div>
</div>
</section>

<section class="section" id="events">
<div class="container">
<div class="text-center mb-5"><p class="eyebrow">WHAT WE STAGE</p><h2>Events made around your vision.</h2></div>
<div class="row g-4">
<div class="col-md-6 col-lg-4"><div class="event-card">
<img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=800&q=80">
<div class="p-4"><i class="bi bi-balloon-heart icon"></i><h4>Birthday Parties</h4><p>Themed decor, cakes, entertainment and memorable celebrations.</p>
<a class="btn btn-dark" href="booking.php?event=Birthday%20Parties">Book This Event</a>
</div></div></div><div class="col-md-6 col-lg-4"><div class="event-card">
<img src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80">
<div class="p-4"><i class="bi bi-heart-fill icon"></i><h4>Weddings</h4><p>Complete wedding planning, decor, catering and coordination.</p>
<a class="btn btn-dark" href="booking.php?event=Weddings">Book This Event</a>
</div></div></div><div class="col-md-6 col-lg-4"><div class="event-card">
<img src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=800&q=80">
<div class="p-4"><i class="bi bi-music-note-beamed icon"></i><h4>Concerts</h4><p>Artists, stage production, lighting, sound and audience experience.</p>
<a class="btn btn-dark" href="booking.php?event=Concerts">Book This Event</a>
</div></div></div><div class="col-md-6 col-lg-4"><div class="event-card">
<img src="https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=800&q=80">
<div class="p-4"><i class="bi bi-people-fill icon"></i><h4>Conferences</h4><p>Professional conferences and business events.</p>
<a class="btn btn-dark" href="booking.php?event=Conferences">Book This Event</a>
</div></div></div><div class="col-md-6 col-lg-4"><div class="event-card">
<img src="https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=800&q=80">
<div class="p-4"><i class="bi bi-gem icon"></i><h4>Engagements</h4><p>Elegant engagement celebrations designed around your story.</p>
<a class="btn btn-dark" href="booking.php?event=Engagements">Book This Event</a>
</div></div></div><div class="col-md-6 col-lg-4"><div class="event-card">
<img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?auto=format&fit=crop&w=800&q=80">
<div class="p-4"><i class="bi bi-building icon"></i><h4>Corporate Events</h4><p>Brand launches, team events and corporate celebrations.</p>
<a class="btn btn-dark" href="booking.php?event=Corporate%20Events">Book This Event</a>
</div></div></div>
</div></div></section>

<section class="section dark-section" id="process"><div class="container">
<div class="text-center mb-5"><p class="eyebrow light">OUR PROCESS</p><h2>From idea to unforgettable.</h2></div>
<div class="row g-4">
<div class="col-md-4"><div class="process-card"><h3>01 Discover</h3><p>We understand your event, vision, guests, requirements and budget.</p></div></div>
<div class="col-md-4"><div class="process-card"><h3>02 Design</h3><p>We create the event concept, venue plan, decor and complete experience.</p></div></div>
<div class="col-md-4"><div class="process-card"><h3>03 Deliver</h3><p>We manage every detail so you can enjoy your event without stress.</p></div></div>
</div></div></section>

<section class="section" id="gallery"><div class="container">
<div class="text-center mb-5"><p class="eyebrow">GALLERY</p><h2>Moments worth remembering.</h2></div>
<div class="row g-4">
<div class="col-md-6"><img class="gallery-img" src="https://images.unsplash.com/photo-1507504031003-b417219a0fde?auto=format&fit=crop&w=900&q=80"></div>
<div class="col-md-6"><img class="gallery-img" src="https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=900&q=80"></div>
<div class="col-md-4"><img class="gallery-img" src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=900&q=80"></div>
<div class="col-md-4"><img class="gallery-img" src="https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=900&q=80"></div>
<div class="col-md-4"><img class="gallery-img" src="https://images.unsplash.com/photo-1519167758481-83f550bb49b3?auto=format&fit=crop&w=900&q=80"></div>
</div></div></section>

<section class="section" id="testimonials"><div class="container">
<div class="text-center mb-5"><p class="eyebrow">REVIEWS</p><h2>Loved by our clients.</h2></div>
<div class="row g-4">
<div class="col-md-4"><div class="testimonial"><div class="stars">★★★★★</div><p>"Occasio transformed our wedding into something truly magical."</p><strong>Priya & Rahul</strong></div></div>
<div class="col-md-4"><div class="testimonial"><div class="stars">★★★★★</div><p>"Our conference was professional, smooth and completely stress-free."</p><strong>Ankit Mehta</strong></div></div>
<div class="col-md-4"><div class="testimonial"><div class="stars">★★★★★</div><p>"From planning to execution, Occasio exceeded our expectations."</p><strong>Neha Shah</strong></div></div>
</div></div></section>
</div>

<footer class="footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-5">
        <h3 class="d-flex align-items-center gap-2">
          <svg class="brand-logo-icon" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect width="40" height="40" rx="10" fill="#0D6EFD"/>
            <path d="M12 14C12 12.8954 12.8954 12 14 12H26C27.1046 12 28 12.8954 28 14V28C28 29.1046 27.1046 30 26 30H14C12.8954 30 12 29.1046 12 28V14Z" stroke="white" stroke-width="2"/>
            <path d="M11 17H29" stroke="white" stroke-width="2"/>
            <path d="M16 10V13" stroke="white" stroke-width="2" stroke-linecap="round"/>
            <path d="M24 10V13" stroke="white" stroke-width="2" stroke-linecap="round"/>
            <circle cx="20" cy="23" r="2" fill="#FFC107"/>
            <path d="M31 9L32.5 12L34 9L31 9Z" fill="#FFC107"/>
          </svg> 
          OCCASIO
        </h3>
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