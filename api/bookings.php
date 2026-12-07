<?php
require "../includes/config.php";
header("Content-Type: application/json; charset=utf-8");
if(!is_logged_in()){
    http_response_code(401);
echo json_encode(["success"=>false,"message"=>"Login required."]);
exit;
}

$method=$_SERVER["REQUEST_METHOD"];
if($method==="GET"){
    if(is_admin()){
        $result=$conn->query("SELECT b.id,b.booking_code,u.name AS customer,b.event_type,b.event_date,b.guests,b.city,b.budget,b.payment_method,b.status FROM bookings b JOIN users u ON u.id=b.user_id ORDER BY b.id DESC");
}else{
        $statement=$conn->prepare("SELECT id,booking_code,event_type,event_date,guests,city,budget,payment_method,status FROM bookings WHERE user_id=? ORDER BY id DESC");
$statement->bind_param("i",$_SESSION["user_id"]);
$statement->execute();
$result=$statement->get_result();
}
    echo json_encode(["success"=>true,"data"=>$result->fetch_all(MYSQLI_ASSOC)]);
exit;
}

if(!is_admin()){
    http_response_code(403);
echo json_encode(["success"=>false,"message"=>"Admin access required."]);
exit;
}

$data=json_decode(file_get_contents("php://input"),true);
if($method==="PUT"){
    $id=(int)($data["id"]??0);
$status=trim($data["status"]??"Payment Pending");
if(!in_array($status,["Payment Pending","Confirmed","Cancelled"],true)){
        http_response_code(400);
echo json_encode(["success"=>false,"message"=>"Invalid status."]);
exit;
}
    $statement=$conn->prepare("UPDATE bookings SET status=? WHERE id=?");
$statement->bind_param("si",$status,$id);
$statement->execute();
echo json_encode(["success"=>true,"message"=>"Booking status updated."]);
exit;
}

if($method==="DELETE"){
    $id=(int)($data["id"]??0);
$statement=$conn->prepare("DELETE FROM bookings WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
echo json_encode(["success"=>true,"message"=>"Booking deleted."]);
exit;
}

http_response_code(405);
echo json_encode(["success"=>false,"message"=>"Method not allowed."]);
?>
