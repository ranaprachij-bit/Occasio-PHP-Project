<?php
session_start();
require_once 'db.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check existing user
    $check = $conn->query("SELECT id FROM admins WHERE username='$username' OR email='$email'");
    if ($check->num_rows > 0) {
        $message = "Username or Email already exists!";
    } else {
        $sql = "INSERT INTO admins (username, email, password) VALUES ('$username', '$email', '$password')";
        if ($conn->query($sql)) {
            header("Location: admin_login.php?registered=1");
            exit;
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Register | Occasio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .card { width: 100%; max-width: 420px; border: none; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .btn-primary { background-color: #0b5ed7; border: none; padding: 10px; }
    </style>
</head>
<body>
    <div class="card p-4">
        <h3 class="text-center fw-bold mb-1">Occasio</h3>
        <p class="text-center text-muted mb-4">Admin Registration</p>
        <?php if ($message): ?>
            <div class="alert alert-danger py-2"><?= $message ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold">Register Admin</button>
            <div class="text-center mt-3">
                <a href="admin_login.php" class="text-decoration-none">Already have an account? Login</a>
            </div>
        </form>
    </div>
</body>
</html>