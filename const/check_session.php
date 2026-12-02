<?php
if(!isset($_COOKIE["__SRMS__logged"])) {
$res = "0";
} else {}

if(!isset($_COOKIE["__SRMS__key"])) {
$res = "0";
}else{
$session_key = $_COOKIE["__SRMS__key"];
$current_ip = $_SERVER['REMOTE_ADDR'];

if ($_COOKIE["__SRMS__logged"] == 3) {

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$stmt = $conn->prepare("SELECT tbl_login_sessions.ip_address, tbl_students.student_id, tbl_students.fname, tbl_students.mname, tbl_students.lname, tbl_students.gender, tbl_students.email, tbl_students.class, tbl_students.password, tbl_students.level, tbl_students.display_image, tbl_students.status
FROM tbl_login_sessions
LEFT JOIN tbl_students ON tbl_students.student_id = tbl_login_sessions.student
WHERE tbl_login_sessions.session_key = ?");
$stmt->execute([$session_key]);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($result) < 1) {
$res = "0";
}else{
foreach($result as $row)
{
$session_ip = $row['ip_address'];
$account_id = $row['student_id'];
$fname = $row['fname'];
$mname = $row['mname'];
$lname = $row['lname'];
$gender = $row['gender'];
$email = $row['email'];
$class = $row['class'];
$login = $row['password'];
$level = $row['level'];
$img = $row['display_image'];
$status = $row['status'];

if ($current_ip == $session_ip) {
$account_active = is_numeric($status)
    ? intval($status) > 0
    : in_array(strtolower($status), ['active', '1', 'true', 'yes'], true);
if ($account_active) {
$res = "1";
}else{
$res = "2";
}
}else{
$res = "3";
}


$stmt = $conn->prepare("SELECT * FROM tbl_classes WHERE id = ?");
$stmt->execute([$class]);
$result = $stmt->fetchAll();
$act_class = $result[0][1];

}

}
}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}

}else{


try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


$stmt = $conn->prepare("SELECT tbl_login_sessions.session_key, tbl_login_sessions.ip_address, tbl_login_sessions.staff, tbl_staff.id AS staff_id, tbl_staff.fname, tbl_staff.lname, tbl_staff.gender, tbl_staff.email, tbl_staff.password, tbl_staff.level, tbl_staff.status
FROM tbl_login_sessions
LEFT JOIN tbl_staff ON tbl_staff.id = tbl_login_sessions.staff
WHERE tbl_login_sessions.session_key = ? ");
$stmt->execute([$session_key]);
$result = $stmt->fetchAll();

if (count($result) < 1) {
$res = "0";
}else{
foreach($result as $row)
{
$session_ip = $row['ip_address'];
}

foreach($result as $row)
{
$account_id = $row['staff_id'];
$fname = $row['fname'];
$lname = $row['lname'];
$gender = $row['gender'];
$email = $row['email'];
$login = $row['password'];
$level = $row['level'];
$status = $row['status'];

if ($current_ip == $session_ip) {
$account_active = is_numeric($status)
    ? intval($status) > 0
    : in_array(strtolower($status), ['active', '1', 'true', 'yes'], true);
if ($account_active) {
$res = "1";
}else{
$res = "2";
}
}else{
$res = "3";
}

}

}
}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}

}
}
?>
