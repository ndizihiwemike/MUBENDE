<?php
chdir('../../');
session_start();
require_once('db/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$password = $_POST['password'];
$designation = $_POST['designation'];
$department = $_POST['department'];

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create staff account (accountant)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO tbl_staff (fname, lname, gender, email, password, level, status) VALUES (?,?,?,?,?,?,?)");
$stmt->execute([$fname, $lname, $gender, $email, $hashed_password, 4, 1]); // Level 4 for accountant, status 1 for active
$staff_id = $conn->lastInsertId();

// Create accountant record
$stmt = $conn->prepare("INSERT INTO tbl_accountants (user_id, first_name, last_name, email, phone, designation, department) VALUES (?,?,?,?,?,?,?)");
$stmt->execute([$staff_id, $fname, $lname, $email, $phone, $designation, $department]);

$_SESSION['reply'] = array (array("success","Accountant registered successfully"));
header("location:../accountants");

}catch(PDOException $e)
{
$_SESSION['reply'] = array (array("danger","Error: " . $e->getMessage()));
header("location:../register_accountant");
}


}else{
header("location:../");
}
?>
