<?php
require "../includes/config.php";
header("Content-Type: application/json; charset=utf-8");
$method=$_SERVER["REQUEST_METHOD"];
if($method==="GET"){
    $statement=$conn->prepare("SELECT id,event_name,event_date,city,description FROM events ORDER BY event_date ASC LIMIT 50");
$statement->execute();
echo json_encode(["success"=>true,"data"=>$statement->get_result()->fetch_all(MYSQLI_ASSOC)]);
exit;
}

if(!is_admin()){
    http_response_code(401);
echo json_encode(["success"=>false,"message"=>"Admin login required."]);
exit;
}

$data=json_decode(file_get_contents("php://input"),true);
if($method==="POST"){
    $name=trim($data["event_name"]??"");
$date=trim($data["event_date"]??"");
$city=trim($data["city"]??"");
$description=trim($data["description"]??"");
if($name===""||$date===""||$city===""){
        http_response_code(400);
echo json_encode(["success"=>false,"message"=>"event_name, event_date and city are required."]);
exit;
}
    $statement=$conn->prepare("INSERT INTO events(event_name,event_date,city,description) VALUES(?,?,?,?)");
$statement->bind_param("ssss",$name,$date,$city,$description);
$statement->execute();
echo json_encode(["success"=>true,"id"=>$statement->insert_id]);
exit;
}

if($method==="PUT"){
    $id=(int)($data["id"]??0);
$name=trim($data["event_name"]??"");
$date=trim($data["event_date"]??"");
$city=trim($data["city"]??"");
$description=trim($data["description"]??"");
$statement=$conn->prepare("UPDATE events SET event_name=?,event_date=?,city=?,description=? WHERE id=?");
$statement->bind_param("ssssi",$name,$date,$city,$description,$id);
$statement->execute();
echo json_encode(["success"=>true,"message"=>"Event updated."]);
exit;
}

if($method==="DELETE"){
    $id=(int)($data["id"]??0);
$statement=$conn->prepare("DELETE FROM events WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
echo json_encode(["success"=>true,"message"=>"Event deleted."]);
exit;
}

http_response_code(405);
echo json_encode(["success"=>false,"message"=>"Method not allowed."]);
?>
