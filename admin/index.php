<?php
$assetPrefix="../";
require "../includes/config.php";
require_admin();
$pageTitle="Admin Panel";
$users=$conn->query("SELECT id,name,email,city,phone,is_admin,created_at FROM users ORDER BY id DESC");
$bookings=$conn->query("SELECT b.*,u.name AS customer FROM bookings b JOIN users u ON u.id=b.user_id ORDER BY b.id DESC");
$messages=$conn->query("SELECT * FROM messages ORDER BY id DESC");
$reviews=$conn->query("SELECT r.*,u.name AS customer FROM reviews r JOIN users u ON u.id=r.user_id ORDER BY r.id DESC");
$events=$conn->query("SELECT * FROM events ORDER BY event_date ASC,id DESC");
$editBooking=null;$editUser=null;$editEvent=null;
if(isset($_GET["edit_booking"])){ $id=(int)$_GET["edit_booking"];
$statement=$conn->prepare("SELECT * FROM bookings WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
$editBooking=$statement->get_result()->fetch_assoc();
}
if(isset($_GET["edit_user"])){ $id=(int)$_GET["edit_user"];
$statement=$conn->prepare("SELECT id,name,email,city,phone,is_admin FROM users WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
$editUser=$statement->get_result()->fetch_assoc();
}
if(isset($_GET["edit_event"])){ $id=(int)$_GET["edit_event"];
$statement=$conn->prepare("SELECT * FROM events WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
$editEvent=$statement->get_result()->fetch_assoc();
}
require "../includes/header.php";
?>
<section class="section pt-5">
<div class="d-flex justify-content-between align-items-center mb-4"><div><span class="eyebrow">ADMIN PANEL</span><h1>Occasio Dashboard</h1><p class="text-muted mb-0">Manage users, events, bookings, contact feedback and reviews.</p></div><div><a href="../index.php" class="btn btn-outline-primary">View Website</a></div></div>

<?php show_flash();
?>
<div class="row g-3 mb-5">
<div class="col-md-3"><div class="stat-card"><span>Total Users</span><strong><?=$users->num_rows?></strong></div></div>
<div class="col-md-3"><div class="stat-card"><span>Events</span><strong><?=$events->num_rows?></strong></div></div>
<div class="col-md-3"><div class="stat-card"><span>Bookings</span><strong><?=$bookings->num_rows?></strong></div></div>
<div class="col-md-3"><div class="stat-card"><span>Feedback</span><strong><?=$messages->num_rows+$reviews->num_rows?></strong></div></div>
</div>

<div class="profile-card mb-4">
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Users</h3></div>
<?php if($editUser): ?>
<form id="user-form" method="post" action="action.php" class="row g-3 mb-4"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="update_user"><input type="hidden" name="id" value="<?=e($editUser['id'])?>">
<div class="col-md-4"><label class="form-label">Name</label><input class="form-control" name="name" placeholder="Name" required value="<?=e($editUser['name']??'')?>"></div><div class="col-md-4"><label class="form-label">Email</label><input class="form-control" type="email" name="email" placeholder="Email" required value="<?=e($editUser['email']??'')?>"></div><div class="col-md-4"><label class="form-label">New Password</label><input class="form-control" name="password" type="password" placeholder="New password (optional)"></div>
<div class="col-md-3"><label class="form-label">City</label><input class="form-control" name="city" placeholder="City" value="<?=e($editUser['city']??'')?>"></div><div class="col-md-3"><label class="form-label">Phone</label><input class="form-control" name="phone" placeholder="Phone" value="<?=e($editUser['phone']??'')?>"></div><div class="col-md-3"><label class="form-label">Role</label><select class="form-select" name="is_admin"><option value="0" <?=!$editUser['is_admin']?'selected':''?>>Client</option><option value="1" <?=$editUser['is_admin']?'selected':''?>>Admin</option></select></div><div class="col-md-3"><label class="form-label">Action</label> <?php if($editEvent): ?><a class="btn btn-outline-secondary" href="index.php#event-form">Cancel</a><?php endif;
?></div></form>
<?php endif; ?>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Event</th><th>Date</th><th>City</th><th>Actions</th></tr></thead><tbody><?php while($ev=$events->fetch_assoc()): ?><tr><td><?=e($ev['event_name'])?></td><td><?=e(date('d-m-Y',strtotime($ev['event_date'])))?></td><td><?=e($ev['city'])?></td><td><a class="btn btn-sm btn-outline-primary" href="index.php?edit_event=<?=$ev['id']?>#event-form">Edit</a> <form method="post" action="action.php" class="d-inline" onsubmit="return confirm('Delete this event?');"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="delete_event"><input type="hidden" name="id" value="<?=$ev['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endwhile;
?></tbody></table></div></div>

<div class="profile-card mb-4"><div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Bookings</h3></div>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Code</th><th>Customer</th><th>Event</th><th>Date</th><th>Guests</th><th>City</th><th>Budget</th><th>Payment</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php while($b=$bookings->fetch_assoc()): ?><tr><td><?=e($b['id'])?></td><td><?=e($b['customer'])?></td><td><?=e($b['event_type'])?></td><td><?=e(date('d-m-Y',strtotime($b['event_date'])))?></td><td><?=e($b['guests'])?></td><td><?=e($b['city'])?></td><td><?=e($b['budget'])?></td><td><?=e($b['payment_method']??'Pending')?></td><td><?=e($b['status'])?></td><td><a class="btn btn-sm btn-outline-primary" href="index.php?edit_booking=<?=$b['id']?>#booking-form">Edit</a> <form method="post" action="action.php" class="d-inline" onsubmit="return confirm('Delete this booking?');"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="delete_booking"><input type="hidden" name="id" value="<?=$b['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endwhile;
?></tbody></table></div>
<?php if($editBooking): ?>
<form id="booking-form" method="post" action="action.php" class="row g-3 mt-3"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="update_booking"><input type="hidden" name="id" value="<?=e($editBooking['id'])?>">
<div class="col-md-4"><label class="form-label">Customer</label><select class="form-select" name="user_id" required><option value="">Select Customer</option><?php $customerList=$conn->query("SELECT id,name,email FROM users ORDER BY name");
while($cu=$customerList->fetch_assoc()): ?><option value="<?=$cu['id']?>" <?=$editBooking['user_id']==$cu['id']?'selected':''?>><?=e($cu['name'])?> - <?=e($cu['email'])?></option><?php endwhile;
?></select></div>
<div class="col-md-4"><label class="form-label">Event Type</label><input class="form-control" name="event_type" placeholder="Event Type" required value="<?=e($editBooking['event_type']??'')?>"></div>
<div class="col-md-4"><label class="form-label">Event Date</label><input class="form-control" type="date" name="event_date" required value="<?=e($editBooking['event_date']??'')?>"></div>
<div class="col-md-3"><label class="form-label">Guests</label><input class="form-control" type="number" min="1" name="guests" placeholder="Guests" required value="<?=e($editBooking['guests']??'')?>"></div>
<div class="col-md-3"><label class="form-label">City</label><input class="form-control" name="city" placeholder="City" required value="<?=e($editBooking['city']??'')?>"></div>
<div class="col-md-3"><label class="form-label">Budget</label><input class="form-control" name="budget" placeholder="Budget" required value="<?=e($editBooking['budget']??'')?>"></div>
<div class="col-md-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach(['Payment Pending','Confirmed','Cancelled'] as $s): ?><option <?=($editBooking['status']??'')===$s?'selected':''?>><?=$s?></option><?php endforeach;
?></select></div>
<div class="col-md-4"><label class="form-label">Payment Method</label><select class="form-select" name="payment_method"><?php foreach(['','UPI','Debit/Credit Card','Net Banking'] as $pm): ?><option value="<?=e($pm)?>" <?=($editBooking['payment_method']??'')===$pm?'selected':''?>><?=e($pm?:'Payment Pending')?></option><?php endforeach;
?></select></div>
<div class="col-md-4"><label class="form-label">Advance Amount</label><input class="form-control" type="number" step="0.01" name="advance_amount" placeholder="Advance Amount" value="<?=e($editBooking['advance_amount']??'5000')?>"></div>
<div class="col-md-4"><label class="form-label">Requirements</label><input class="form-control" name="requirements" placeholder="Requirements" value="<?=e($editBooking['requirements']??'')?>"></div>
<div class="col-12"><button class="btn btn-primary">Update Booking</button> <a class="btn btn-outline-secondary" href="index.php">Cancel</a></div></form>
<?php endif;
?></div>

<div class="profile-card mb-4"><h3>Contact Us Feedback</h3><p class="text-muted">Messages submitted from the Contact Us page.</p><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Delete</th></tr></thead><tbody><?php while($m=$messages->fetch_assoc()): ?><tr><td><?=e($m['name'])?></td><td><?=e($m['email'])?></td><td><?=e($m['subject'])?></td><td><?=e($m['message'])?></td><td><?=e($m['created_at'])?></td><td><form method="post" action="action.php" onsubmit="return confirm('Delete this feedback?');"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="delete_message"><input type="hidden" name="id" value="<?=$m['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endwhile;
?></tbody></table></div></div>

<div class="profile-card mb-5"><h3>Customer Reviews / Feedback</h3><p class="text-muted">Reviews submitted by customers.</p><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Customer</th><th>Rating</th><th>Feedback</th><th>Date</th><th>Delete</th></tr></thead><tbody><?php while($r=$reviews->fetch_assoc()): ?><tr><td><?=e($r['customer'])?></td><td><?=e($r['rating'])?> / 5</td><td><?=e($r['review_text'])?></td><td><?=e($r['created_at'])?></td><td><form method="post" action="action.php" onsubmit="return confirm('Delete this review?');"><input type="hidden" name="csrf" value="<?=csrf_token()?>"><input type="hidden" name="action" value="delete_review"><input type="hidden" name="id" value="<?=$r['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endwhile;
?></tbody></table></div></div>
</section><?php require "../includes/footer.php";
?>
