<?php
$pageTitle="My Profile";
require "includes/config.php";
require_login();
if($_SERVER["REQUEST_METHOD"]==="POST"){
    check_csrf();
if(isset($_POST["save_city"])){
        $city=trim($_POST["city"]);
if($city===""){
            flash("danger","City cannot be empty.");
}else{
            $statement=$conn->prepare("UPDATE users SET city=? WHERE id=?");
$statement->bind_param("si",$city,$_SESSION["user_id"]);
$statement->execute();
setcookie("occasio_city",$city,time()+60*60*24*30,"/");
flash("success","Profile city updated and saved in a cookie.");
}
        redirect("profile.php");
}

}

$statement=$conn->prepare("SELECT id,name,email,phone,city,created_at FROM users WHERE id=?");
$statement->bind_param("i",$_SESSION["user_id"]);
$statement->execute();
$u=$statement->get_result()->fetch_assoc();
$statement=$conn->prepare("SELECT * FROM bookings WHERE user_id=? ORDER BY created_at DESC");
$statement->bind_param("i",$_SESSION["user_id"]);
$statement->execute();
$bookings=$statement->get_result();
require "includes/header.php";
?>
<section class="section pt-5">
<div class="row g-4">
<div class="col-lg-8">
<div class="profile-card">
<div class="d-flex justify-content-between align-items-center mb-3">
<h3 class="mb-0">My Bookings</h3>
<a href="book.php" class="btn btn-primary">New Booking</a>
</div>
<?php if($bookings->num_rows): ?>
<div class="table-responsive">
<table class="table align-middle">
<thead><tr><th>Code</th><th>Event</th><th>Date</th><th>Status</th><th></th></tr></thead>
<tbody>
<?php while($b=$bookings->fetch_assoc()): ?>
<tr>
<td><?=e($b["booking_code"])?></td>
<td><?=e($b["event_type"])?></td>
<td><?=e(date("d M Y",strtotime($b["event_date"])))?></td>
<td><span class="badge bg-<?=($b["status"]==="Confirmed"?"success":"warning text-dark")?>"><?=e($b["status"])?></span></td>
<td>
<a href="booking.php?id=<?=$b["id"]?>" class="btn btn-sm btn-outline-primary">View</a>
</td>
</tr>
<?php endwhile;
?>
</tbody>
</table>
</div>
<?php else: ?>
<p class="text-muted">No bookings yet.</p>
<?php endif;
?>
</div>
</div>
</div>
</section>
<?php require "includes/footer.php";
?>
