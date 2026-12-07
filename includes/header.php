<?php require_once __DIR__."/config.php";
$pageTitle = $pageTitle ?? "Occasio";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($pageTitle)?> | Occasio
</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="<?=($assetPrefix ?? '')?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand" href="<?=($assetPrefix ?? '')?>index.php">
<img src="<?=($assetPrefix ?? '')?>assets/img/logo.png" alt="Occasio">
</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon">
</span>
</button>
<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto align-items-lg-center">
<li>
<a class="nav-link" href="<?=($assetPrefix ?? '')?>index.php">Home
</a>
</li>
<li>
<a class="nav-link" href="<?=($assetPrefix ?? '')?>index.php#events">Events
</a>
</li>
<li>
<a class="nav-link" href="<?=($assetPrefix ?? '')?>index.php#process">Process
</a>
</li>
<li>
<a class="nav-link" href="<?=($assetPrefix ?? '')?>index.php#reviews">Reviews
</a>
</li>
<li>
<a class="nav-link" href="<?=($assetPrefix ?? '')?>contact.php">Contact
</a>
</li>
<?php if(is_logged_in() && !is_admin()): ?>
<li>
<a class="nav-link" href="<?=($assetPrefix ?? '')?>profile.php">My Profile
</a>
</li>
<?php endif; ?>
<?php if(is_logged_in()): ?>
<?php if(is_admin()): ?>
<li>
<a class="nav-link" href="<?=($assetPrefix ?? '')?>admin/index.php">Admin
</a>
</li><?php endif;
?>
<li>
<a class="nav-link text-danger" href="<?=($assetPrefix ?? '')?>logout.php">Logout
</a>
</li>
<?php else: ?>
<li>
<a class="nav-link" href="<?=($assetPrefix ?? '')?>login.php">Login
</a>
</li>
<li>
<a class="btn btn-primary ms-lg-2" href="<?=($assetPrefix ?? '')?>register.php">Register
</a>
</li><?php endif;
?>
<?php if(is_logged_in()): ?>
<li>
<a class="btn btn-primary ms-lg-2" href="<?=($assetPrefix ?? '')?>book.php">Book Event
</a>
</li>
<?php else: ?>
<li>
<a class="btn btn-primary ms-lg-2" href="<?=($assetPrefix ?? '')?>register.php">Book Event
</a>
</li>
<?php endif;
?>
</ul>
</div>
</div>
</nav>
<main class="page">
<div class="container"><?=show_flash()?>
