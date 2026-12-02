<?php
chdir('../../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "4") {}else{header("location:../../");}
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
<title>MTZSS - Add Transaction</title>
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
<li><a class="app-menu__item" href="accounts/budgets"><i class="app-menu__icon feather icon-pie-chart"></i><span class="app-menu__label">Budgets</span></a></li>
<li><a class="app-menu__item" href="accounts/reports"><i class="app-menu__icon feather icon-bar-chart-2"></i><span class="app-menu__label">Reports</span></a></li>
</ul>
</aside>
<main class="app-content">
<div class="app-title">
<div>
<h1>Add New Transaction</h1>
</div>
</div>

<div class="row">
<div class="col-md-8">
<div class="tile">
<h3 class="tile-title">Transaction Details</h3>
<div class="tile-body">
<form enctype="multipart/form-data" action="accounts/core/save_transaction.php" class="app_frm" method="POST" autocomplete="OFF">

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Transaction Type *</label>
<select name="transaction_type" class="form-control" required>
<option selected disabled value="">Select Type</option>
<option value="income">Income</option>
<option value="expense">Expense</option>
</select>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Transaction Date *</label>
<input type="date" name="transaction_date" class="form-control" autocomplete="off" required>
</div>
<script>
document.querySelector('input[name="transaction_date"]').valueAsDate = new Date();
</script>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Category *</label>
<input type="text" name="category" class="form-control" placeholder="e.g., Tuition Fees" autocomplete="off" required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Amount (UGshs) *</label>
<input type="number" name="amount" class="form-control" placeholder="0.00" step="0.01" autocomplete="off" required>
</div>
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
<input type="text" name="reference_number" class="form-control" placeholder="e.g., Receipt Number" autocomplete="off">
</div>
</div>

<div class="mb-3">
<label class="form-label">Description</label>
<textarea name="description" class="form-control" rows="4" placeholder="Enter transaction details"></textarea>
</div>

<div class="mb-3">
<label class="form-label">Status</label>
<select name="status" class="form-control">
<option value="completed">Completed</option>
<option value="pending">Pending</option>
</select>
</div>

<div class="mb-3">
<button type="submit" class="btn btn-primary app_btn">Save Transaction</button>
<a href="accounts/transactions" class="btn btn-secondary">Cancel</a>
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
