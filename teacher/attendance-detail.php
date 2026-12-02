<?php
chdir('../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "2" && isset($_GET['id'])) {}else{header("location:../");}

$attendance_id = $_GET['id'];
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
<title>MTZSS - Attendance Details</title>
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
<li><a class="dropdown-item" href="teacher/profile"><i class="bi bi-person me-2 fs-5"></i> Profile</a></li>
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
<p class="app-sidebar__user-designation">Teacher</p>
</div>
</div>
<ul class="app-menu">
<li><a class="app-menu__item" href="teacher"><i class="app-menu__icon feather icon-monitor"></i><span class="app-menu__label">Dashboard</span></a></li>
<li><a class="app-menu__item" href="teacher/profile"><i class="app-menu__icon feather icon-user"></i><span class="app-menu__label">Profile</span></a></li>
<li><a class="app-menu__item active" href="teacher/attendance"><i class="app-menu__icon feather icon-clipboard"></i><span class="app-menu__label">Register Attendance</span></a></li>
<li><a class="app-menu__item" href="teacher/attendance-view"><i class="app-menu__icon feather icon-list"></i><span class="app-menu__label">View Attendance</span></a></li>
</ul>
</aside>
<main class="app-content">
<div class="app-title">
<div>
<h1>Attendance Details</h1>
</div>
</div>

<div class="row">
<div class="col-md-12">
<div class="tile">
<h4 class="tile-title">Attendance Record</h4>
<div class="table-responsive">
<table class="table table-hover table-bordered" id="detailTable">
<thead>
<tr>
<th width="5%">#</th>
<th width="30%">Student Name</th>
<th width="20%">Registration</th>
<th width="20%">Status</th>
</tr>
</thead>
<tbody>
<?php

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT ar.id, s.fname, s.mname, s.lname, s.student_id, ar.status
FROM tbl_attendance_records ar
LEFT JOIN tbl_students s ON ar.student_id = s.id
WHERE ar.attendance_id = ?
ORDER BY s.fname ASC");
$stmt->execute([$attendance_id]);
$records = $stmt->fetchAll();

$n = 1;
foreach($records as $row) {
    $badge_class = 'bg-success';
    if($row[5] == 'Absent') $badge_class = 'bg-danger';
    if($row[5] == 'Late') $badge_class = 'bg-warning';
?>
<tr>
<td><?php echo $n; ?></td>
<td><?php echo $row[1].' '.$row[2].' '.$row[3]; ?></td>
<td><?php echo $row[4]; ?></td>
<td><span class="badge <?php echo $badge_class; ?>"><?php echo $row[5]; ?></span></td>
</tr>
<?php
$n++;
}

}catch(PDOException $e) {
echo "Connection failed: " . $e->getMessage();
}

?>
</tbody>
</table>
</div>
<div class="mt-3">
<a href="teacher/attendance-view" class="btn btn-secondary">Back to Records</a>
</div>
</div>
</div>
</div>

</main>

<script src="js/jquery-3.7.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
<script src="loader/waitMe.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.js"></script>
<script type="text/javascript">$('#detailTable').DataTable({"sort" : false});</script>
<script src="js/sweetalert2@11.js"></script>
</body>

</html>
