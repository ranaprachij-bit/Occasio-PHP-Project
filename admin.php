<?php
session_start();
require_once 'db.php';

// Authentication Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit;
}

// Action Handler for CRUD Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $table = $_POST['table'] ?? '';

    // DELETE Action
    if ($action === 'delete') {
        $id = (int)$_POST['id'];
        $conn->query("DELETE FROM `$table` WHERE id = $id");
    }

    // INSERT / UPDATE for Events Table
    if ($table === 'events') {
        $name = $conn->real_escape_string($_POST['name']);
        $description = $conn->real_escape_string($_POST['description']);
        $price = (float)$_POST['price'];
        $status = $conn->real_escape_string($_POST['status']);

        if ($action === 'create') {
            $conn->query("INSERT INTO events (name, description, price, status) VALUES ('$name', '$description', $price, '$status')");
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            $conn->query("UPDATE events SET name='$name', description='$description', price=$price, status='$status' WHERE id=$id");
        }
    }

    // INSERT / UPDATE for Venues Table
    if ($table === 'venues') {
        $name = $conn->real_escape_string($_POST['name']);
        $location = $conn->real_escape_string($_POST['location']);
        $capacity = (int)$_POST['capacity'];
        $price = (float)$_POST['price'];
        $status = $conn->real_escape_string($_POST['status']);

        if ($action === 'create') {
            $conn->query("INSERT INTO venues (name, location, capacity, price, status) VALUES ('$name', '$location', $capacity, $price, '$status')");
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            $conn->query("UPDATE venues SET name='$name', location='$location', capacity=$capacity, price=$price, status='$status' WHERE id=$id");
        }
    }

    // UPDATE ONLY for Users Table (No Create/Insert)
    if ($table === 'users' && $action === 'update') {
        $id = (int)$_POST['id'];
        $name = $conn->real_escape_string($_POST['name']);
        $email = $conn->real_escape_string($_POST['email']);
        
        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET name='$name', email='$email', password='$password' WHERE id=$id");
        } else {
            $conn->query("UPDATE users SET name='$name', email='$email' WHERE id=$id");
        }
    }

    header("Location: admin.php?tab=" . $table);
    exit;
}

$active_tab = $_GET['tab'] ?? 'dashboard';
$edit_id = (int)($_GET['edit_id'] ?? 0);
$search = trim($_GET['search'] ?? '');

// Fetch item data if editing
$edit_item = null;
if ($edit_id > 0 && in_array($active_tab, ['events', 'users', 'venues'])) {
    $res = $conn->query("SELECT * FROM `$active_tab` WHERE id = $edit_id");
    if ($res && $res->num_rows > 0) {
        $edit_item = $res->fetch_assoc();
    }
}

// Quick Dashboard Metrics
$total_events = $conn->query("SELECT COUNT(*) as cnt FROM events")->fetch_assoc()['cnt'] ?? 0;
$total_venues =$conn->query("SELECT COUNT(*) as cnt FROM venues")->fetch_assoc()['cnt'] ?? 0;
$total_users =$conn->query("SELECT COUNT(*) as cnt FROM users")->fetch_assoc()['cnt'] ?? 0;
$total_bookings =$conn->query("SELECT COUNT(*) as cnt FROM bookings")->fetch_assoc()['cnt'] ?? 0;
$total_messages =$conn->query("SELECT COUNT(*) as cnt FROM contact_messages")->fetch_assoc()['cnt'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Occasio Control Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { min-height: 100vh; background: #1e293b; color: #fff; width: 250px; position: fixed; }
        .sidebar .nav-link { color: #94a3b8; padding: 12px 20px; border-radius: 6px; margin: 2px 10px; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #0f172a; color: #38bdf8; }
        .main-content { margin-left: 250px; padding: 30px; }
        .metric-card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.04); }
        .card-table { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.04); }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar Navigation -->
    <div class="sidebar d-flex flex-column justify-content-between p-3">
        <div>
            <div class="d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom border-secondary">
                <i class="bi bi-calendar-event fs-4 text-primary"></i>
                <h4 class="m-0 fw-bold">OCCASIO</h4>
            </div>
            <nav class="nav nav-pills flex-column">
                <a class="nav-link <?= $active_tab == 'dashboard' ? 'active' : '' ?>" href="?tab=dashboard"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                <a class="nav-link <?= $active_tab == 'events' ? 'active' : '' ?>" href="?tab=events"><i class="bi bi-balloon me-2"></i> Events</a>
                <a class="nav-link <?= $active_tab == 'venues' ? 'active' : '' ?>" href="?tab=venues"><i class="bi bi-building me-2"></i> Venues</a>
                <a class="nav-link <?= $active_tab == 'users' ? 'active' : '' ?>" href="?tab=users"><i class="bi bi-people me-2"></i> Users</a>
                <a class="nav-link <?= $active_tab == 'bookings' ? 'active' : '' ?>" href="?tab=bookings"><i class="bi bi-journal-check me-2"></i> Bookings</a>
                <a class="nav-link <?= $active_tab == 'contact_messages' ? 'active' : '' ?>" href="?tab=contact_messages"><i class="bi bi-envelope me-2"></i> Contacts</a>
                <a class="nav-link <?= $active_tab == 'feedback' ? 'active' : '' ?>" href="?tab=feedback"><i class="bi bi-star me-2"></i> Feedback</a>
                <a class="nav-link <?= $active_tab == 'payments' ? 'active' : '' ?>" href="?tab=payments"><i class="bi bi-credit-card me-2"></i> Payments</a>
                <a class="nav-link <?= $active_tab == 'cart' ? 'active' : '' ?>" href="index.php"><i class="bi bi-cart me-2"></i> Website</a> 
            </nav>
        </div>
        <div>
            <div class="px-2 mb-2 text-muted small">Logged in as: <strong><?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?></strong></div>
            <a href="admin_logout.php" class="btn btn-outline-danger w-100"><i class="bi bi-box-arrow-right me-1"></i> Logout</a>
        </div>
    </div>

    <!-- Main Content Panel -->
    <div class="main-content w-100">
        
        <!-- DASHBOARD OVERVIEW -->
        <?php if ($active_tab === 'dashboard'): ?>
            <h3 class="mb-4 fw-bold">Dashboard Overview</h3>
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card metric-card p-3 bg-white">
                        <div class="text-muted small">Total Events</div>
                        <div class="fs-2 fw-bold text-primary"><?= $total_events ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card metric-card p-3 bg-white">
                        <div class="text-muted small">Total Venues</div>
                        <div class="fs-2 fw-bold text-info"><?= $total_venues ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card metric-card p-3 bg-white">
                        <div class="text-muted small">Registered Users</div>
                        <div class="fs-2 fw-bold text-success"><?= $total_users ?></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card metric-card p-3 bg-white">
                        <div class="text-muted small">Total Bookings</div>
                        <div class="fs-2 fw-bold text-warning"><?= $total_bookings ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- VENUES MANAGEMENT -->
        <?php if ($active_tab === 'venues'): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold m-0">Venues Management</h3>
                <form method="GET" class="d-flex gap-2" style="max-width: 300px;">
                    <input type="hidden" name="tab" value="venues">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search venue..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                    <?php if (!empty($search)): ?>
                        <a href="?tab=venues" class="btn btn-sm btn-secondary"><i class="bi bi-x-circle"></i></a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Form: Add/Edit Venue -->
            <div class="card p-3 mb-4 card-table bg-white">
                <h5 class="card-title mb-3"><?= $edit_item ? 'Edit Venue' : 'Add New Venue' ?></h5>
                <form method="POST" class="row g-3">
                    <input type="hidden" name="table" value="venues">
                    <input type="hidden" name="action" value="<?= $edit_item ? 'update' : 'create' ?>">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
                    <?php endif; ?>
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control" placeholder="Venue Name" value="<?= htmlspecialchars($edit_item['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="location" class="form-control" placeholder="Location" value="<?= htmlspecialchars($edit_item['location'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="capacity" class="form-control" placeholder="Capacity" value="<?= $edit_item['capacity'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price (₹)" value="<?= $edit_item['price'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-1">
                        <select name="status" class="form-select">
                            <option value="Active" <?= ($edit_item['status'] ?? '') === 'Active' ? 'selected' : '' ?>>Active</option>
                            <option value="Inactive" <?= ($edit_item['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex gap-1">
                        <button type="submit" class="btn btn-primary w-100"><?= $edit_item ? 'Update' : 'Add' ?></button>
                        <?php if ($edit_item): ?>
                            <a href="?tab=venues" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Table: Display Venues -->
            <div class="card card-table bg-white">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr><th>ID</th><th>Venue Name</th><th>Location</th><th>Capacity</th><th>Price</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query = "SELECT * FROM venues";
                            if (!empty($search)) {
                                $safe_search =$conn->real_escape_string($search);$query .= " WHERE name LIKE '%$safe_search%' OR location LIKE '%$safe_search%' OR capacity LIKE '%$safe_search%' OR price LIKE '%$safe_search%'";
                            }
                            $res = $conn->query($query);
                            ?>
                            <?php if ($res &&$res->num_rows > 0): ?>
                                <?php while ($row =$res->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= htmlspecialchars($row['location']) ?></td>
                                        <td><?= number_format($row['capacity']) ?> Guests</td>
                                        <td>₹<?= number_format($row['price'], 2) ?></td>
                                        <td><span class="badge bg-<?= $row['status'] == 'Active' ? 'success' : 'secondary' ?>"><?= $row['status'] ?></span></td>
                                        <td>
                                            <a href="?tab=venues&edit_id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="table" value="venues">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this venue?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center text-muted py-4">No venues found matching your search.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- EVENTS MANAGEMENT -->
        <?php if ($active_tab === 'events'): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold m-0">Events Management</h3>
                <form method="GET" class="d-flex gap-2" style="max-width: 300px;">
                    <input type="hidden" name="tab" value="events">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search event..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                    <?php if (!empty($search)): ?>
                        <a href="?tab=events" class="btn btn-sm btn-secondary"><i class="bi bi-x-circle"></i></a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card p-3 mb-4 card-table bg-white">
                <h5 class="card-title mb-3"><?= $edit_item ? 'Edit Event' : 'Add New Event' ?></h5>
                <form method="POST" class="row g-3">
                    <input type="hidden" name="table" value="events">
                    <input type="hidden" name="action" value="<?= $edit_item ? 'update' : 'create' ?>">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
                    <?php endif; ?>
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control" placeholder="Event Name" value="<?= htmlspecialchars($edit_item['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="description" class="form-control" placeholder="Description" value="<?= htmlspecialchars($edit_item['description'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" value="<?= $edit_item['price'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="Active" <?= ($edit_item['status'] ?? '') === 'Active' ? 'selected' : '' ?>>Active</option>
                            <option value="Inactive" <?= ($edit_item['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-1 d-flex gap-1">
                        <button type="submit" class="btn btn-primary w-100"><?= $edit_item ? 'Update' : 'Add' ?></button>
                        <?php if ($edit_item): ?>
                            <a href="?tab=events" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="card card-table bg-white">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr><th>ID</th><th>Name</th><th>Description</th><th>Price</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            $query = "SELECT * FROM events";
                            if (!empty($search)) {
                                $safe_search =$conn->real_escape_string($search);$query .= " WHERE name LIKE '%$safe_search%' OR description LIKE '%$safe_search%' OR price LIKE '%$safe_search%'";
                            }
                            $res = $conn->query($query);
                            ?>
                            <?php if ($res &&$res->num_rows > 0): ?>
                                <?php while ($row =$res->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td><?= htmlspecialchars($row['description']) ?></td>
                                        <td>₹<?= number_format($row['price'], 2) ?></td>
                                        <td><span class="badge bg-<?= $row['status'] == 'Active' ? 'success' : 'secondary' ?>"><?= $row['status'] ?></span></td>
                                        <td>
                                            <a href="?tab=events&edit_id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="table" value="events">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this event?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center text-muted py-4">No events found matching your search.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- USERS MANAGEMENT -->
        <?php if ($active_tab === 'users'): ?>
            <h3 class="mb-3 fw-bold">User Accounts</h3>

            <?php if ($edit_item): ?>
            <div class="card p-3 mb-4 card-table bg-white">
                <h5 class="card-title mb-3">Edit User</h5>
                <form method="POST" class="row g-3">
                    <input type="hidden" name="table" value="users">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control" placeholder="User Name" value="<?= htmlspecialchars($edit_item['name'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <input type="email" name="email" class="form-control" placeholder="Email" value="<?= htmlspecialchars($edit_item['email'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-3">
                        <input type="password" name="password" class="form-control" placeholder="New Password (Optional)">
                    </div>
                    <div class="col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary w-100">Update</button>
                        <a href="?tab=users" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
            <?php endif; ?>

            <div class="card card-table bg-white">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Created At</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php $res =$conn->query("SELECT * FROM users"); ?>
                            <?php while ($row =$res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['name']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    <td><?= $row['created_at'] ?></td>
                                    <td>
                                        <a href="?tab=users&edit_id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="table" value="users">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- BOOKINGS MANAGEMENT -->
        <?php if ($active_tab === 'bookings'): ?>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="fw-bold m-0">Bookings Records</h3>
                <form method="GET" class="d-flex gap-2" style="max-width: 300px;">
                    <input type="hidden" name="tab" value="bookings">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search booking, city, type..." value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
                    <?php if (!empty($search)): ?>
                        <a href="?tab=bookings" class="btn btn-sm btn-secondary"><i class="bi bi-x-circle"></i></a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="card card-table bg-white">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <?php
                        $query = "SELECT * FROM bookings";
                        if (!empty($search)) {
                            $safe_search =$conn->real_escape_string($search);$query .= " WHERE booking_id LIKE '%$safe_search%' OR event_type LIKE '%$safe_search%' OR city LIKE '%$safe_search%' OR status LIKE '%$safe_search%' OR requirements LIKE '%$safe_search%'";
                        }
                        $res =$conn->query($query);$fields = $res ? $res->fetch_fields() : [];
                        ?>
                        <thead class="table-dark">
                            <tr>
                                <?php foreach ($fields as$field): ?>
                                    <th><?= ucfirst(str_replace('_', ' ', $field->name)) ?></th>
                                <?php endforeach; ?>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($res &&$res->num_rows > 0): ?>
                                <?php while ($row =$res->fetch_assoc()): ?>
                                    <tr>
                                        <?php foreach ($row as$val): ?>
                                            <td><?= htmlspecialchars($val ?? '') ?></td>
                                        <?php endforeach; ?>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="table" value="bookings">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete entry?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="100%" class="text-center text-muted py-4">No records found matching your search.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <!-- OTHER READ-ONLY DATA TABLES -->
        <?php if (in_array($active_tab, ['contact_messages', 'feedback', 'cart', 'payments'])): ?>
            <h3 class="mb-3 fw-bold text-capitalize"><?= str_replace('_', ' ', $active_tab) ?> Records</h3>
            <div class="card card-table bg-white">
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <?php
                        $res =$conn->query("SELECT * FROM `$active_tab`");
                        $fields = $res ? $res->fetch_fields() : [];
                        ?>
                        <thead class="table-dark">
                            <tr>
                                <?php foreach ($fields as$field): ?>
                                    <th><?= ucfirst(str_replace('_', ' ', $field->name)) ?></th>
                                <?php endforeach; ?>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($res &&$res->num_rows > 0): ?>
                                <?php while ($row =$res->fetch_assoc()): ?>
                                    <tr>
                                        <?php foreach ($row as$val): ?>
                                            <td><?= htmlspecialchars($val ?? '') ?></td>
                                        <?php endforeach; ?>
                                        <td>
                                            <form method="POST" class="d-inline">
                                                <input type="hidden" name="table" value="<?= $active_tab ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete entry?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="100%" class="text-center text-muted py-4">No records found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>