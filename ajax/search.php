<?php require "../includes/config.php";
header("Content-Type: application/json");$q=trim($_GET["q"]??"");$like="%".$q."%";$statement=$conn->prepare("SELECT id,name,email,city FROM users WHERE name LIKE ? OR email LIKE ? OR city LIKE ? ORDER BY name LIMIT 20");$statement->bind_param("sss",$like,$like,$like);$statement->execute();echo json_encode($statement->get_result()->fetch_all(MYSQLI_ASSOC));
?>
