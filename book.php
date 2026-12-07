<?php $pageTitle="Book Event";
require "includes/config.php";
require_login();
$selected=$_GET["event"]??"";
$allowed=["Birthday Parties","Weddings","Concerts","Conferences","Engagements","Corporate Events"];
if($_SERVER["REQUEST_METHOD"]==="POST"){check_csrf();$type=$_POST["event_type"];$date=$_POST["event_date"];$guests=(int)$_POST["guests"];$city=trim($_POST["city"]);$budget=$_POST["budget"];$req=trim($_POST["requirements"]);
$validDate=false;
if($date!==""){
    $dateObject=DateTime::createFromFormat("Y-m-d",$date);
if($dateObject && $dateObject->format("Y-m-d")===$date){$validDate=true;
}
}
if(!in_array($type,$allowed,true)||!$validDate||$date<date("Y-m-d")||$guests<1||$city===""||$budget===""||$req==="") flash("danger","Please enter valid booking details.");
else {$code="OC".date("ymdHis").random_int(100,999);$statement=$conn->prepare("INSERT INTO bookings(booking_code,user_id,event_type,event_date,guests,city,budget,requirements) VALUES(?,?,?,?,?,?,?,?)");$statement->bind_param("sississs",$code,$_SESSION["user_id"],$type,$date,$guests,$city,$budget,$req);$statement->execute();redirect("payment.php?id=".$statement->insert_id);
}
}
require "includes/header.php";
?>
<section class="form-section">
<div class="form-card booking-form mx-auto">
<div class="text-center">
<span class="eyebrow">BOOK YOUR EVENT
</span>
<h1>Plan your occasion
</h1>
<p>Tell us what you have in mind. An advance of ₹5,000 is used for the demo payment step.
</p>
</div>
<form method="post">
<input type="hidden" name="csrf" value="<?=csrf_token()?>">
<div class="row g-3">
<div class="col-md-6">
<label class="form-label">Event Type
</label>
<select name="event_type" class="form-select" required>
<option value="">Select Event
</option><?php foreach($allowed as $x): ?>
<option <?=($selected===$x?"selected":"")?>><?=e($x)?>
</option><?php endforeach;
?>
</select>
</div>
<div class="col-md-6">
<label class="form-label">Event Date
</label>
<input type="date" name="event_date" min="<?=date("Y-m-d")?>" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Number of Guests
</label>
<input type="number" name="guests" min="1" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">City
</label>
<input name="city" class="form-control" required>
</div>
<div class="col-md-6">
<label class="form-label">Budget
</label>
<select name="budget" class="form-select" required>
<option value="">Select Budget
</option>
<option>Below ₹50,000
</option>
<option>₹50,000 – ₹1,00,000
</option>
<option>₹1,00,000 – ₹5,00,000
</option>
<option>Above ₹5,00,000
</option>
</select>
</div>
<div class="col-12">
<label class="form-label">Requirements
</label>
<textarea name="requirements" rows="5" class="form-control" placeholder="Theme, venue, catering, decoration, entertainment..." required>
</textarea>
</div>
<div class="col-12">
<button class="btn btn-primary w-100">Continue to Payment
</button>
</div>
</div>
</form>
</div>
</section><?php require "includes/footer.php";
?>
