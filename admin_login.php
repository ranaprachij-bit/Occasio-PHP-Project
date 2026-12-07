<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM admins WHERE email = '$email'");
    if ($res && $res->num_rows > 0) {
        $admin = $res->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_name'] = $admin['username'];
            header("Location: admin.php");
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Admin email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Occasio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: #f0f4f8; 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0;
        }
        .card { 
            width: 100%; 
            max-width: 400px; 
            border: none; 
            border-radius: 12px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
        }
        .btn-primary { 
            background-color: #0b5ed7; 
            border: none; 
            padding: 10px; 
        }
    </style>
</head>
<body>
    <div class="card p-4">
        <h3 class="text-center fw-bold mb-1">Occasio</h3>
        <p class="text-center text-muted mb-4">Admin Dashboard Login</p>
        
        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success py-2">Registration successful! Please login.</div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger py-2"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold">Sign In</button>
            <div class="text-center mt-3">
                <a href="admin_register.php" class="text-decoration-none">Create an Admin Account</a>
            </div>
        </form>
    </div>
</body>
</html>