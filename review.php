<?php $pageTitle="Write a Review";
require "includes/config.php";
require_login();if($_SERVER["REQUEST_METHOD"]==="POST"){check_csrf();$rating=(int)$_POST["rating"];$text=trim($_POST["review"]);if($rating<1||$rating>5||strlen($text)<5) flash("danger","Please select 1–5 stars and write a meaningful review.");else{$statement=$conn->prepare("INSERT INTO reviews(user_id,rating,review_text) VALUES(?,?,?)");$statement->bind_param("iis",$_SESSION["user_id"],$rating,$text);$statement->execute();flash("success","Thank you for your review!");redirect("index.php#reviews");
}
}require "includes/header.php";?>
<section class="form-section">
<div class="form-card mx-auto">
<div class="text-center">
<span class="eyebrow">CLIENT REVIEW
</span>
<h1>Share your experience
</h1>
</div>
<form method="post">
<input type="hidden" name="csrf" value="<?=csrf_token()?>">
<div class="mb-3">
<label class="form-label">Rating
</label>
<select name="rating" class="form-select" required>
<option value="">Choose
</option>
<option value="5">★★★★★ — Excellent
</option>
<option value="4">★★★★ — Very good
</option>
<option value="3">★★★ — Good
</option>
<option value="2">★★ — Needs improvement
</option>
<option value="1">★ — Poor
</option>
</select>
</div>
<div class="mb-4">
<label class="form-label">Review
</label>
<textarea name="review" rows="5" maxlength="500" class="form-control" required>
</textarea>
</div>
<button class="btn btn-primary w-100">Publish Review
</button>
</form>
</div>
</section><?php require "includes/footer.php";
?>
