<?php
chdir('../../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "4") {}else{header("location:../../");}

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Get terms for dropdown
$stmt = $conn->prepare("SELECT id, name FROM tbl_terms ORDER BY id DESC");
$stmt->execute();
$terms = $stmt->fetchAll();

// Get students for dropdown
$stmt = $conn->prepare("SELECT student_id, fname, mname, lname FROM tbl_students ORDER BY fname ASC");
$stmt->execute();
$students = $stmt->fetchAll();

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
<title>MTZSS - Record Student Fee</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<base href="../../">
<link rel="stylesheet" type="text/css" href="css/main.css">
<link rel="icon" href="images/icon.ico">
<link rel="stylesheet" type="text/css" href="cdn.jsdelivr.net/npm/bootstrap-icons%401.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.css">
<link type="text/css" rel="stylesheet" href="loader/waitMe.css">
</head>
<body class="app sidebar-mini">

<header class="app-header"><a class="app-header__logo" href="javascript:void(0);">MTZSS</a>
<a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>

<ul class="app-nav">

<li class="dropdown"><a class="app-nav__item" href="#" data-bs-toggle="dropdown" aria-label="Open Profile Menu"><i class="bi bi-person fs-4"></i></a>
<ul class="dropdown-menu settings-menu dropdown-menu-right">
<li><a class="dropdown-item" href="accounts/profile"><i class="bi bi-person me-2 fs-5"></i> Profile</a></li>
<li><a class="dropdown-item" href="logout"><i class="bi bi-box-arrow-right me-2 fs-5"></i> Logout</a></li>
</ul>
</li>
</ul>
</header>

<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
<div class="app-sidebar__user">
<div>
<p class="app-sidebar__user-name"><?php echo $fname.' '.$lname; ?></p>
<p class="app-sidebar__user-designation">Accountant</p>
</div>
</div>
<ul class="app-menu">
<li><a class="app-menu__item" href="accounts"><i class="app-menu__icon feather icon-monitor"></i><span class="app-menu__label">Dashboard</span></a></li>
<li><a class="app-menu__item" href="accounts/transactions"><i class="app-menu__icon feather icon-activity"></i><span class="app-menu__label">Transactions</span></a></li>
<li><a class="app-menu__item" href="accounts/income"><i class="app-menu__icon feather icon-plus-circle"></i><span class="app-menu__label">Income</span></a></li>
<li><a class="app-menu__item" href="accounts/expenses"><i class="app-menu__icon feather icon-minus-circle"></i><span class="app-menu__label">Expenses</span></a></li>
<li><a class="app-menu__item" href="accounts/student_fees"><i class="app-menu__icon feather icon-dollar-sign"></i><span class="app-menu__label">Student Fees</span></a></li>
<li><a class="app-menu__item" href="accounts/budgets"><i class="app-menu__icon feather icon-pie-chart"></i><span class="app-menu__label">Budgets</span></a></li>
<li><a class="app-menu__item" href="accounts/reports"><i class="app-menu__icon feather icon-bar-chart-2"></i><span class="app-menu__label">Reports</span></a></li>
</ul>
</aside>
<main class="app-content">
<div class="app-title">
<div>
<h1>Record Student Fee Payment</h1>
</div>
</div>

<div class="row">
<div class="col-md-8">
<div class="tile">
<h3 class="tile-title">Fee Payment Details</h3>
<div class="tile-body">
<form enctype="multipart/form-data" action="accounts/core/save_fee_payment.php" class="app_frm" method="POST" autocomplete="OFF">

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Student *</label>
<select name="student_id" class="form-control" required>
<option selected disabled value="">Select Student</option>
<?php
foreach($students as $student) {
$full_name = trim($student[1] . ' ' . $student[2] . ' ' . $student[3]);
echo '<option value="'.$student[0].'">'.$full_name.' ('.$student[0].')</option>';
}
?>
</select>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Term *</label>
<select name="term" class="form-control" required>
<option selected disabled value="">Select Term</option>
<?php
foreach($terms as $term_option) {
echo '<option value="'.$term_option[0].'">'.$term_option[1].'</option>';
}
?>
</select>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Amount (UGshs) *</label>
<input type="number" name="amount" class="form-control" placeholder="0.00" step="0.01" autocomplete="off" required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Payment Date *</label>
<input type="date" name="payment_date" class="form-control" autocomplete="off" required>
</div>
<script>
document.querySelector('input[name="payment_date"]').valueAsDate = new Date();
</script>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Payment Method *</label>
<select name="payment_method" class="form-control" required>
<option selected disabled value="">Select Payment Method</option>
<option value="Cash">Cash</option>
<option value="Bank Transfer">Bank Transfer</option>
<option value="Cheque">Cheque</option>
<option value="Mobile Money">Mobile Money</option>
<option value="Other">Other</option>
</select>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Reference Number</label>
<input type="text" name="reference_number" class="form-control" placeholder="e.g., Receipt/Receipt Number" autocomplete="off">
</div>
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="3" placeholder="Additional details about the payment"></textarea>
</div>

<div class="mb-3">
<label class="form-label">Status</label>
<select name="status" class="form-control">
<option value="completed">Completed</option>
<option value="pending">Pending</option>
</select>
</div>

<div class="mb-3">
<button type="submit" class="btn btn-primary app_btn">Save Payment</button>
<a href="accounts/student_fees" class="btn btn-secondary">Cancel</a>
</div>

</form>
</div>
</div>
</div>
</div>

</main>

<script src="js/jquery-3.7.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
<script src="loader/waitMe.js"></script>
<script src="js/sweetalert2@11.js"></script>
<script src="js/forms.js"></script>
<?php require_once('const/check-reply.php'); ?>
</body>

</html>
