<?php
require "../includes/config.php";
require_admin();
if($_SERVER["REQUEST_METHOD"]!=="POST"){ redirect("index.php");
}
check_csrf();
$action=$_POST["action"] ?? "";
try {
    if($action==="update_user"){
        $id=(int)$_POST["id"];
$name=trim($_POST["name"]);
$email=trim($_POST["email"]);
$city=trim($_POST["city"]);
$phone=trim($_POST["phone"]);
$is_admin=(int)$_POST["is_admin"];
$statement=$conn->prepare("UPDATE users SET name=?,email=?,city=?,phone=?,is_admin=? WHERE id=?");
$statement->bind_param("ssssii",$name,$email,$city,$phone,$is_admin,$id);
$statement->execute();
if($_POST["password"]!==""){
            $hash=password_hash($_POST["password"],PASSWORD_DEFAULT);
$statement=$conn->prepare("UPDATE users SET password=? WHERE id=?");
$statement->bind_param("si",$hash,$id);
$statement->execute();
}
        if($id===$_SESSION["user_id"]) $_SESSION["is_admin"]=$is_admin;
flash("success","User updated successfully.");
}
    elseif($action==="delete_user"){
        $id=(int)$_POST["id"];
if($id===$_SESSION["user_id"]) { flash("danger","You cannot delete your own admin account.");
redirect("index.php");
}
        $statement=$conn->prepare("DELETE FROM users WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
flash("success","User deleted successfully.");
}
    elseif($action==="create_booking"){
        $user_id=(int)$_POST["user_id"];
$type=trim($_POST["event_type"]);
$date=$_POST["event_date"];
$guests=(int)$_POST["guests"];
$city=trim($_POST["city"]);
$budget=trim($_POST["budget"]);
$req=trim($_POST["requirements"]);
$payment=trim($_POST["payment_method"]);
$advance=(float)$_POST["advance_amount"];
$status=$_POST["status"];
$code="OC".date("ymdHis").random_int(100,999);
$statement=$conn->prepare("INSERT INTO bookings(booking_code,user_id,event_type,event_date,guests,city,budget,requirements,payment_method,advance_amount,status) VALUES(?,?,?,?,?,?,?,?,?,?,?)");
$statement->bind_param("sississssds",$code,$user_id,$type,$date,$guests,$city,$budget,$req,$payment,$advance,$status);
$statement->execute();
flash("success","Booking created successfully.");
}
    elseif($action==="update_booking"){
        $id=(int)$_POST["id"];
$user_id=(int)$_POST["user_id"];
$type=trim($_POST["event_type"]);
$date=$_POST["event_date"];
$guests=(int)$_POST["guests"];
$city=trim($_POST["city"]);
$budget=trim($_POST["budget"]);
$req=trim($_POST["requirements"]);
$payment=trim($_POST["payment_method"]);
$advance=(float)$_POST["advance_amount"];
$status=$_POST["status"];
$statement=$conn->prepare("UPDATE bookings SET user_id=?,event_type=?,event_date=?,guests=?,city=?,budget=?,requirements=?,payment_method=?,advance_amount=?,status=? WHERE id=?");
$statement->bind_param("ississssdsi",$user_id,$type,$date,$guests,$city,$budget,$req,$payment,$advance,$status,$id);
$statement->execute();
flash("success","Booking updated successfully.");
}
    elseif($action==="delete_booking"){
        $id=(int)$_POST["id"];
$statement=$conn->prepare("DELETE FROM bookings WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
flash("success","Booking deleted successfully.");
}
    elseif($action==="create_event"){
        $name=trim($_POST["event_name"]);
$date=$_POST["event_date"];
$city=trim($_POST["city"]);
$description=trim($_POST["description"]);
$statement=$conn->prepare("INSERT INTO events(event_name,event_date,city,description) VALUES(?,?,?,?)");
$statement->bind_param("ssss",$name,$date,$city,$description);
$statement->execute();
flash("success","Event added successfully.");
}
    elseif($action==="update_event"){
        $id=(int)$_POST["id"];
$name=trim($_POST["event_name"]);
$date=$_POST["event_date"];
$city=trim($_POST["city"]);
$description=trim($_POST["description"]);
$statement=$conn->prepare("UPDATE events SET event_name=?,event_date=?,city=?,description=? WHERE id=?");
$statement->bind_param("ssssi",$name,$date,$city,$description,$id);
$statement->execute();
flash("success","Event updated successfully.");
}
    elseif($action==="delete_event"){
        $id=(int)$_POST["id"];
$statement=$conn->prepare("DELETE FROM events WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
flash("success","Event deleted successfully.");
}
    elseif($action==="delete_review"){
        $id=(int)$_POST["id"];
$statement=$conn->prepare("DELETE FROM reviews WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
flash("success","Review deleted successfully.");
}
    elseif($action==="delete_message"){
        $id=(int)$_POST["id"];
$statement=$conn->prepare("DELETE FROM messages WHERE id=?");
$statement->bind_param("i",$id);
$statement->execute();
flash("success","Message deleted successfully.");
}
    else {
        flash("danger","Invalid admin action.");
}
} catch (Throwable $e) {
    flash("danger","Operation failed. Please check the entered data.");
}

redirect("index.php");
?>
