<?php
chdir('../../');
session_start();
require_once('db/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$transaction_type = $_POST['transaction_type'] ?? null;
$category = $_POST['category'] ?? null;
$description = $_POST['description'] ?? '';
$amount = $_POST['amount'] ?? null;
$reference_number = (!empty($_POST['reference_number'])) ? $_POST['reference_number'] : null;
$payment_date = $_POST['payment_date'] ?? null;
$payment_method = $_POST['payment_method'] ?? '';
$status = $_POST['status'] ?? 'completed';

// Use current date as fallback if no date provided
if (empty($payment_date)) {
$payment_date = date('Y-m-d');
}

// Validate required fields
if (!$transaction_type || !$category || !$amount || !$payment_date) {
$missing = [];
if (!$transaction_type) $missing[] = 'transaction type';
if (!$category) $missing[] = 'category';
if (!$amount) $missing[] = 'amount';
if (!$payment_date) $missing[] = 'payment date';
$_SESSION['reply'] = array (array("danger","Error: Missing required fields - " . implode(', ', $missing)));
header("location:../../accounts/transactions");
exit;
}

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("INSERT INTO tbl_transactions (transaction_type, category, description, amount, reference_number, transaction_date, payment_method, status) 
VALUES (?,?,?,?,?,?,?,?)");
$stmt->execute([$transaction_type, $category, $description, $amount, $reference_number, $payment_date, $payment_method, $status]);

$_SESSION['reply'] = array (array("success","Transaction added successfully"));
header("location:../transactions");

}catch(PDOException $e)
{
$_SESSION['reply'] = array (array("danger","Error: " . $e->getMessage()));
header("location:../transactions");
}


}else{
header("location:../");
}
?>
