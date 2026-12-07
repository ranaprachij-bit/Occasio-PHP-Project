<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = "localhost";
$user = "root";
$pass = "";
$db = "event_booking";
try { $conn = new mysqli($host, $user, $pass, $db);
}
catch (Throwable $e) { die("Database connection failed. Please check includes/config.php and MySQL.");
}
function e($value){ return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect($url){ header("Location: $url");
exit;
}
function is_logged_in(){ return isset($_SESSION["user_id"]);
}
function require_login(){ if(!is_logged_in()) redirect("login.php?error=login_required");
}
function is_admin(){ return isset($_SESSION["is_admin"]) && $_SESSION["is_admin"] === 1;
}
function require_admin(){ if(!is_admin()) redirect("../login.php");
}
function csrf_token(){ if(empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(32));
return $_SESSION["csrf"];
}
function check_csrf(){ if(!hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf"] ?? "")) die("Invalid request token.");
}
function flash($type,$msg){ $_SESSION["flash"] = [$type,$msg];
}
function show_flash(){ if(isset($_SESSION["flash"])){ [$type,$msg]=$_SESSION["flash"];
unset($_SESSION["flash"]);
echo '
<div class="alert alert-'.e($type).' alert-dismissible fade show" role="alert">'.e($msg).'
<button class="btn-close" data-bs-dismiss="alert">
</button>
</div>';
}
}
?>
