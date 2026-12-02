<?php
chdir('../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "0") {}else{header("location:../");}
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
<title>MTZSS - Register Accountant</title>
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
<li><a class="dropdown-item" href="admin/profile"><i class="bi bi-person me-2 fs-5"></i> Profile</a></li>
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
<p class="app-sidebar__user-designation">Administrator</p>
</div>
</div>
<ul class="app-menu">
<li><a class="app-menu__item" href="admin"><i class="app-menu__icon feather icon-monitor"></i><span class="app-menu__label">Dashboard</span></a></li>
<li><a class="app-menu__item" href="admin/teachers"><i class="app-menu__icon feather icon-users"></i><span class="app-menu__label">Teachers</span></a></li>
<li><a class="app-menu__item" href="admin/students"><i class="app-menu__icon feather icon-users"></i><span class="app-menu__label">Students</span></a></li>
<li><a class="app-menu__item" href="admin/accountants"><i class="app-menu__icon feather icon-briefcase"></i><span class="app-menu__label">Accountants</span></a></li>
</ul>
</aside>
<main class="app-content">
<div class="app-title">
<div>
<h1>Register Accountant</h1>
</div>
</div>

<div class="row">
<div class="col-md-8">
<div class="tile">
<h3 class="tile-title">Accountant Details</h3>
<div class="tile-body">
<form enctype="multipart/form-data" action="admin/core/register_accountant.php" class="app_frm" method="POST" autocomplete="OFF">

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">First Name *</label>
<input type="text" name="fname" class="form-control" autocomplete="given-name" required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Last Name *</label>
<input type="text" name="lname" class="form-control" autocomplete="family-name" required>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Email Address *</label>
<input type="email" name="email" class="form-control" autocomplete="email" required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Phone Number</label>
<input type="tel" name="phone" class="form-control" autocomplete="tel">
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Gender *</label>
<select name="gender" class="form-control" required>
<option selected disabled value="">Select Gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Password *</label>
<input type="password" name="password" class="form-control" autocomplete="new-password" required>
</div>
</div>

<div class="row">
<div class="col-md-6 mb-3">
<label class="form-label">Designation</label>
<input type="text" name="designation" class="form-control" placeholder="e.g., Senior Accountant">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Department</label>
<input type="text" name="department" class="form-control" value="Accounts" readonly>
</div>
</div>

<div class="mb-3">
<button type="submit" class="btn btn-primary app_btn">Register Accountant</button>
<a href="admin/accountants" class="btn btn-secondary">Cancel</a>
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
