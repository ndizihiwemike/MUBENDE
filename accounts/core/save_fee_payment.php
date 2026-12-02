<?php
chdir('../../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/rand.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$student_id = $_POST['student_id'];
$amount = $_POST['amount'];
$payment_date = $_POST['payment_date'];
$payment_method = $_POST['payment_method'];
$reference_number = $_POST['reference_number'];
$term = $_POST['term'];
$description = $_POST['description'];
$status = $_POST['status'] ?? 'completed';

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("INSERT INTO tbl_student_fees (student_id, amount, payment_date, payment_method, reference_number, term, description, status) VALUES (?,?,?,?,?,?,?,?)");
$stmt->execute([$student_id, $amount, $payment_date, $payment_method, $reference_number, $term, $description, $status]);

$_SESSION['reply'] = array (array("success", "Fee payment recorded successfully"));
header("location:../../accounts/student_fees");

}catch(PDOException $e)
{
$_SESSION['reply'] = array (array("danger", "Error: " . $e->getMessage()));
header("location:../../accounts/student_fees");
}

}else{
header("location:../../");
}
?>
