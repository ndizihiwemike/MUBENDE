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
<title>MTZSS - Register Attendance</title>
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
</ul>
</aside>
<main class="app-content">
<div class="app-title">
<div>
<h1>Register Student Attendance</h1>
</div>
</div>

<div class="row">
<div class="col-md-12">
<div class="tile">
<h4 class="tile-title">Select Subject & Class</h4>
<form method="POST" action="" id="filterForm">
<div class="row">
<div class="col-md-4">
<div class="mb-3">
<label class="form-label">Select Subject</label>
<select required name="combination" id="combination" class="form-control">
<option value="">-- Select Subject --</option>
<?php
try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT * FROM tbl_subject_combinations
LEFT JOIN tbl_subjects ON tbl_subject_combinations.subject = tbl_subjects.id
WHERE tbl_subject_combinations.teacher = ?");
$stmt->execute([$account_id]);
$combinations = $stmt->fetchAll();

foreach($combinations as $row) {
    // row[0] = id, row[6] = subject name from join
    echo '<option value="'.$row[0].'">'.$row[6].'</option>';
}
}catch(PDOException $e) {
echo "Connection failed: " . $e->getMessage();
}
?>
</select>
</div>
</div>
<div class="col-md-4">
<div class="mb-3">
<label class="form-label">Select Date</label>
<input required type="date" name="attendance_date" id="attendance_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
</div>
</div>
<div class="col-md-4">
<div class="mb-3">
<label class="form-label">&nbsp;</label>
<button type="submit" class="btn btn-primary w-100">Load Students</button>
</div>
</div>
</div>
</form>
</div>
</div>

<?php
$selected_combination = isset($_POST['combination']) ? $_POST['combination'] : '';
$attendance_date = isset($_POST['attendance_date']) ? $_POST['attendance_date'] : '';

if (!empty($selected_combination)) {
?>
<div class="row">
<div class="col-md-12">
<div class="tile">
<h4 class="tile-title">Mark Attendance for <?php echo date('d-M-Y', strtotime($attendance_date)); ?></h4>
<form method="POST" action="teacher/core/save_attendance">
<input type="hidden" name="combination" value="<?php echo $selected_combination; ?>">
<input type="hidden" name="attendance_date" value="<?php echo $attendance_date; ?>">

<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead>
<tr>
<th width="5%">#</th>
<th width="30%">Student Name</th>
<th width="20%">Registration</th>
<th width="45%">
<div class="row">
<div class="col-md-4 text-center">Present</div>
<div class="col-md-4 text-center">Absent</div>
<div class="col-md-4 text-center">Late</div>
</div>
</th>
</tr>
</thead>
<tbody>
<?php
try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT * FROM tbl_subject_combinations WHERE id = ?");
$stmt->execute([$selected_combination]);
$comb_data = $stmt->fetchAll();

if(count($comb_data) > 0) {
    $class_list = unserialize($comb_data[0][1]);
    
    if(count($class_list) > 0) {
        $placeholders = implode(',', array_fill(0, count($class_list), '?'));
        $stmt = $conn->prepare("SELECT student_id, fname, mname, lname, class 
        FROM tbl_students 
        WHERE class IN (".$placeholders.")
        ORDER BY fname ASC");
        $stmt->execute($class_list);
        $students = $stmt->fetchAll();
        
        if(count($students) > 0) {
            $n = 1;
            foreach($students as $student) {
?>
<tr>
<td><?php echo $n; ?></td>
<td><?php echo $student[2].' '.$student[3].' '.$student[4]; ?></td>
<td><?php echo $student[1]; ?></td>
<td>
<div class="row">
<div class="col-md-4 text-center">
<input type="radio" name="attendance[<?php echo $student[0]; ?>]" value="Present" checked>
</div>
<div class="col-md-4 text-center">
<input type="radio" name="attendance[<?php echo $student[0]; ?>]" value="Absent">
</div>
<div class="col-md-4 text-center">
<input type="radio" name="attendance[<?php echo $student[0]; ?>]" value="Late">
</div>
</div>
</td>
</tr>
<?php
$n++;
            }
        } else {
            echo '<tr><td colspan="4" class="text-center text-danger">No students found in the selected classes</td></tr>';
        }
    } else {
        echo '<tr><td colspan="4" class="text-center text-danger">No classes assigned to this combination</td></tr>';
    }
} else {
    echo '<tr><td colspan="4" class="text-center text-danger">Subject combination not found</td></tr>';
}
}catch(PDOException $e) {
echo "Connection failed: " . $e->getMessage();
}
?>
</tbody>
</table>
</div>

<div class="mt-3">
<button type="submit" class="btn btn-success btn-lg">Save Attendance</button>
<a href="teacher/attendance" class="btn btn-secondary btn-lg">Clear</a>
</div>
</form>
</div>
</div>
<?php } ?>

</main>

<script src="js/jquery-3.7.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/main.js"></script>
<script src="loader/waitMe.js"></script>
<script src="js/forms.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.js"></script>
<script src="js/sweetalert2@11.js"></script>
</body>

</html>
