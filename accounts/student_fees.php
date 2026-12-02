<?php
chdir('../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "4") {}else{header("location:../");}
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
<title>MTZSS - Student Fees</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<base href="../">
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
<li class="treeview"><a class="app-menu__item" href="javascript:void(0);" data-toggle="treeview"><i class="app-menu__icon feather icon-users"></i><span class="app-menu__label">Students</span><i class="treeview-indicator bi bi-chevron-right"></i></a>
<ul class="treeview-menu">
<li><a class="treeview-item" href="accounts/register_students"><i class="icon bi bi-circle-fill"></i> Register Students</a></li>
<li><a class="treeview-item" href="accounts/import_students"><i class="icon bi bi-circle-fill"></i> Import Students</a></li>
<li><a class="treeview-item" href="accounts/manage_students"><i class="icon bi bi-circle-fill"></i> Manage Students</a></li>
</ul>
</li>
<li><a class="app-menu__item" href="accounts/reports"><i class="app-menu__icon feather icon-bar-chart-2"></i><span class="app-menu__label">Reports</span></a></li>
</ul>
</aside>
<main class="app-content">
<div class="app-title">
<div>
<h1>Student Fees</h1>
</div>
</div>

<div class="row">
<div class="col-md-12">
<div class="tile">
<div class="tile-body">
<a href="accounts/core/new_fee_payment.php" class="btn btn-primary mb-3">Record New Payment</a>

<table class="table table-hover table-bordered" id="srmsTable">
<thead>
<tr>
<th>Student Name</th>
<th>Student ID</th>
<th>Term</th>
<th>Amount</th>
<th>Payment Date</th>
<th>Payment Method</th>
<th>Reference</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT sf.id, sf.student_id, CONCAT(s.fname,' ',s.lname) as student_name, sf.amount, sf.payment_date, sf.payment_method, sf.reference_number, sf.term, sf.status, t.name FROM tbl_student_fees sf LEFT JOIN tbl_students s ON sf.student_id = s.student_id LEFT JOIN tbl_terms t ON sf.term = t.id ORDER BY sf.payment_date DESC");
$stmt->execute();
$result = $stmt->fetchAll();

if(count($result) > 0) {
foreach($result as $row)
{
$status_badge = ($row[8] == 'completed') ? '<span class="badge bg-success">Completed</span>' : '<span class="badge bg-warning">Pending</span>';
?>
<tr>
<td><?php echo $row[2]; ?></td>
<td><?php echo $row[1]; ?></td>
<td><?php echo $row[9]; ?></td>
<td>UGshs <?php echo number_format($row[3], 2); ?></td>
<td><?php echo $row[4]; ?></td>
<td><?php echo $row[5]; ?></td>
<td><?php echo $row[6]; ?></td>
<td><?php echo $status_badge; ?></td>
<td>
<a onclick="del('accounts/core/drop_fee_payment?id=<?php echo $row[0]; ?>', 'Delete Payment?');" href="javascript:void(0);" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php
}
}else{
echo '<tr><td class="text-center text-muted" style="padding: 20px;">No fee payments recorded yet</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>';
}

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}

?>

</tbody>
</table>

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
<script type="text/javascript" src="js/plugins/jquery.dataTables.min.js"></script>
<!-- <script type="text/javascript" src="js/plugins/dataTables.bootstrap.min.js"></script> -->
<script type="text/javascript">$('#srmsTable').DataTable({"sort" : false});</script>
<?php require_once('const/check-reply.php'); ?>
</body>

</html>
