<?php
chdir('../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "3") {}else{header("location:../"); exit;}

$payments = array();
$total_paid = 0;
$pending_amount = 0;
$fees_error = '';

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT sf.amount, sf.payment_date, sf.payment_method, sf.reference_number, sf.status, sf.description, COALESCE(t.name, 'Not specified') AS term_name FROM tbl_student_fees sf LEFT JOIN tbl_terms t ON sf.term = t.id WHERE sf.student_id = ? ORDER BY sf.payment_date DESC, sf.id DESC");
$stmt->execute([$account_id]);
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($payments as $payment) {
if ($payment['status'] === 'completed') {
$total_paid += (float) $payment['amount'];
} else {
$pending_amount += (float) $payment['amount'];
}
}
} catch (PDOException $e) {
$fees_error = 'Unable to load your fee records at the moment.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>MTZSS - My Fees</title>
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
<li><a class="dropdown-item" href="student/settings"><i class="bi bi-person me-2 fs-5"></i> Change Password</a></li>
<li><a class="dropdown-item" href="logout"><i class="bi bi-box-arrow-right me-2 fs-5"></i> Logout</a></li>
</ul>
</li>
</ul>
</header>
<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
<div class="app-sidebar__user"><div>
<p class="app-sidebar__user-name"><?php echo htmlspecialchars($fname.' '.$lname, ENT_QUOTES, 'UTF-8'); ?></p>
<p class="app-sidebar__user-designation">Student</p>
</div></div>
<ul class="app-menu">
<li><a class="app-menu__item" href="student"><i class="app-menu__icon feather icon-monitor"></i><span class="app-menu__label">Dashboard</span></a></li>
<li><a class="app-menu__item" href="student/view"><i class="app-menu__icon feather icon-user"></i><span class="app-menu__label">My Profile</span></a></li>
<li><a class="app-menu__item" href="student/subjects"><i class="app-menu__icon feather icon-book-open"></i><span class="app-menu__label">My Subjects</span></a></li>
<li><a class="app-menu__item" href="student/results"><i class="app-menu__icon feather icon-file-text"></i><span class="app-menu__label">My Examination Results</span></a></li>
<li><a class="app-menu__item active" href="student/fees"><i class="app-menu__icon feather icon-credit-card"></i><span class="app-menu__label">My Fees</span></a></li>
<li><a class="app-menu__item" href="student/grading-system"><i class="app-menu__icon feather icon-award"></i><span class="app-menu__label">Grading System</span></a></li>
<li><a class="app-menu__item" href="student/division-system"><i class="app-menu__icon feather icon-layers"></i><span class="app-menu__label">Division System</span></a></li>
</ul>
</aside>
<main class="app-content">
<div class="app-title"><div><h1>My Fees</h1></div></div>
<?php if ($fees_error !== '') { ?><div class="alert alert-danger"><?php echo $fees_error; ?></div><?php } ?>
<div class="row">
<div class="col-md-4"><div class="tile"><p class="mb-0 text-muted">Total Paid</p><h2 class="text-success">UGshs <?php echo number_format($total_paid, 2); ?></h2></div></div>
<div class="col-md-4"><div class="tile"><p class="mb-0 text-muted">Pending Payments</p><h2 class="text-warning">UGshs <?php echo number_format($pending_amount, 2); ?></h2></div></div>
<div class="col-md-4"><div class="tile"><p class="mb-0 text-muted">Outstanding Balance</p><h2 class="text-muted">Not configured</h2><small class="text-muted">Ask the accounts office for the current fee balance.</small></div></div>
</div>
<div class="row"><div class="col-md-12"><div class="tile"><h3 class="tile-title">Payment History</h3><div class="table-responsive">
<table class="table table-hover table-bordered" id="srmsTable"><thead><tr><th>Date</th><th>Term</th><th>Amount</th><th>Method</th><th>Reference</th><th>Status</th><th>Description</th></tr></thead><tbody>
<?php if (count($payments) > 0) { foreach ($payments as $payment) { $completed = $payment['status'] === 'completed'; ?>
<tr><td><?php echo htmlspecialchars($payment['payment_date'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($payment['term_name'], ENT_QUOTES, 'UTF-8'); ?></td><td>UGshs <?php echo number_format((float) $payment['amount'], 2); ?></td><td><?php echo htmlspecialchars($payment['payment_method'] ?: '-', ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo htmlspecialchars($payment['reference_number'] ?: '-', ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo $completed ? '<span class="badge bg-success">Completed</span>' : '<span class="badge bg-warning">Pending</span>'; ?></td><td><?php echo htmlspecialchars($payment['description'] ?: '-', ENT_QUOTES, 'UTF-8'); ?></td></tr>
<?php } } else { ?><tr><td colspan="7" class="text-center text-muted">No fee payments recorded yet.</td></tr><?php } ?>
</tbody></table>
</div></div></div></div>
</main>
<script src="js/jquery-3.7.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
<script src="loader/waitMe.js"></script>
<script type="text/javascript" src="js/plugins/jquery.dataTables.min.js"></script>
<script type="text/javascript">$('#srmsTable').DataTable({"sort": false});</script>
</body>
</html>