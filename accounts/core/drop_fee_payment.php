<?php
chdir('../../');
session_start();
require_once('db/config.php');

$id = $_GET['id'];

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("DELETE FROM tbl_student_fees WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['reply'] = array (array("success", "Fee payment deleted successfully"));
header("location:../../accounts/student_fees");

}catch(PDOException $e)
{
$_SESSION['reply'] = array (array("danger", "Error: " . $e->getMessage()));
header("location:../../accounts/student_fees");
}
?>
