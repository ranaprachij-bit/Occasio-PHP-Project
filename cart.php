<?php
require_once "db.php";

// Redirect if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";

// 1. ADD TO CART ACTION
if (isset($_GET['add'])) {
    $event_id = (int)$_GET['add'];
    $quantity = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;

    // Check if event already in cart
    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND event_id = ?");
    $check->bind_param("ii", $user_id, $event_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $new_qty = $row['quantity'] + $quantity;
        $update = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->bind_param("ii", $new_qty, $row['id']);
        $update->execute();
        $update->close();
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, event_id, quantity) VALUES (?, ?, ?)");
        $insert->bind_param("iii", $user_id, $event_id, $quantity);
        $insert->execute();
        $insert->close();
    }
    $check->close();
    
    header("Location: cart.php");
    exit;
}

// 2. REMOVE FROM CART ACTION
if (isset($_GET['remove'])) {
    $cart_id = (int)$_GET['remove'];
    $delete = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $delete->bind_param("ii", $cart_id, $user_id);
    $delete->execute();
    $delete->close();

    header("Location: cart.php");
    exit;
}

// Fetch Cart Data with Joined Event Details
$sql = "SELECT c.id AS cart_id, c.quantity, e.id AS event_id, e.name, e.price, e.description 
        FROM cart c 
        JOIN events e ON c.event_id = e.id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Cart | Occasio Event Management</title>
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
        <li class="nav-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
        <li class="nav-item"><a class="nav-link active" href="cart.php"><i class="bi bi-cart3"></i> Cart</a></li>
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

<div class="container" style="margin-top: 120px; margin-bottom: 80px;">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart-check"></i> Your Event Cart</h2>

    <?php if ($cart_items->num_rows > 0): ?>
        <div class="table-responsive bg-white p-3 rounded shadow-sm">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Event Name</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $grand_total = 0;
                    while ($item = $cart_items->fetch_assoc()): 
                        $total = $item['price'] * $item['quantity'];
                        $grand_total += $total;
                    ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($item['name']) ?></strong>
                                <small class="d-block text-muted"><?= htmlspecialchars($item['description']) ?></small>
                            </td>
                            <td>₹<?= number_format($item['price'], 2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td><strong>₹<?= number_format($total, 2) ?></strong></td>
                            <td class="text-center">
                                <a href="cart.php?remove=<?= $item['cart_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Remove this item?')">
                                    <i class="bi bi-trash"></i> Remove
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold fs-5">Grand Total:</td>
                        <td colspan="2" class="fw-bold fs-5 text-success">₹<?= number_format($grand_total, 2) ?></td>
                    </tr>
                </tfoot>
            </table>

            <div class="d-flex justify-content-between mt-4">
                <a href="index.php#events" class="btn btn-outline-dark"><i class="bi bi-arrow-left"></i> Continue Exploring</a>
                <a href="booking.php" class="btn btn-dark"><i class="bi bi-calendar-check"></i> Proceed to Booking</a>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5 bg-white rounded shadow-sm">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h4 class="mt-3">Your cart is currently empty</h4>
            <p class="text-muted">Explore our events and add your choices to the cart.</p>
            <a href="index.php#events" class="btn btn-dark mt-2">Explore Events</a>
        </div>
    <?php endif; ?>
</div>

<footer class="footer">
  <div class="container">
    <p class="text-white-50 mb-0">© 2026 Occasio Events. All rights reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>