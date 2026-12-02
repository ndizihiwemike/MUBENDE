<?php
chdir('../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "2") {}else{header("location:../");}
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
<title>MTZSS - Attendance Records</title>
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
<h1>Attendance Records</h1>
</div>
</div>

<div class="row">
<div class="col-md-12">
<div class="tile">
<h4 class="tile-title">My Attendance Records</h4>
<div class="table-responsive">
<table class="table table-hover table-bordered" id="attendanceTable">
<thead>
<tr>
<th>Subject</th>
<th>Class</th>
<th>Date</th>
<th>Total Students</th>
<th>Present</th>
<th>Absent</th>
<th>Late</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT a.id, a.subject_combination_id, a.class_id, a.attendance_date, 
(SELECT COUNT(*) FROM tbl_attendance_records WHERE attendance_id = a.id) as total,
(SELECT COUNT(*) FROM tbl_attendance_records WHERE attendance_id = a.id AND status = 'Present') as present,
(SELECT COUNT(*) FROM tbl_attendance_records WHERE attendance_id = a.id AND status = 'Absent') as absent,
(SELECT COUNT(*) FROM tbl_attendance_records WHERE attendance_id = a.id AND status = 'Late') as late
FROM tbl_attendance a
WHERE a.teacher_id = ?
ORDER BY a.attendance_date DESC");
$stmt->execute([$account_id]);
$records = $stmt->fetchAll();

foreach($records as $row) {
    // Get subject name from combination
    $subj_stmt = $conn->prepare("SELECT subject FROM tbl_subject_combinations WHERE id = ?");
    $subj_stmt->execute([$row[1]]);
    $subject_result = $subj_stmt->fetch();
    $subject_name = $subject_result ? $subject_result[0] : 'N/A';
    
    // Get class name
    $class_stmt = $conn->prepare("SELECT name FROM tbl_classes WHERE id = ?");
    $class_stmt->execute([$row[2]]);
    $class_result = $class_stmt->fetch();
    $class_name = $class_result ? $class_result[0] : 'N/A';
?>
<tr>
<td><?php echo $subject_name; ?></td>
<td><?php echo $class_name; ?></td>
<td><?php echo date('d-M-Y', strtotime($row[3])); ?></td>
<td><?php echo $row[4]; ?></td>
<td><span class="badge bg-success"><?php echo $row[5]; ?></span></td>
<td><span class="badge bg-danger"><?php echo $row[6]; ?></span></td>
<td><span class="badge bg-warning"><?php echo $row[7]; ?></span></td>
<td>
<a href="teacher/attendance-detail?id=<?php echo $row[0]; ?>" class="btn btn-info btn-sm">View</a>
</td>
</tr>
<?php
}

}catch(PDOException $e) {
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
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.js"></script>
<script type="text/javascript">$('#attendanceTable').DataTable({"sort" : false});</script>
<script src="js/sweetalert2@11.js"></script>
</body>

</html>
