<?php
chdir('../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "4") {}else{header("location:../");}
if (!isset($_SESSION['student_list'])) {
header("location:./");
}
$students = $_SESSION['student_list'];
//$matches = implode(',', $students);
//$matches = preg_replace('/[A-Z0-9]/', '?', $matches);
$matches = str_split(str_repeat("?", count($students)));
$matches = implode(',', $matches);
// print_r($matches);
// exit;
?>
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<head>
<title>MTZSS - Manage Students</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<base href="../">
<link rel="stylesheet" type="text/css" href="css/main.css">
<link rel="icon" href="images/icon.ico">
<link rel="stylesheet" type="text/css" href="cdn.jsdelivr.net/npm/bootstrap-icons%401.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.css">
<link type="text/css" rel="stylesheet" href="loader/waitMe.css">
<link rel="stylesheet" href="select2/dist/css/select2.min.css">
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
<h1>Manage Students</h1>
</div>
</div>


<div class="row">
<div class="col-md-12">
<div class="tile">
<div class="tile-body">
<div class="table-responsive">
<h3 class="tile-title">Manage Students</h3>
<table class="table table-hover table-bordered" id="srmsTable">
<thead>
<tr>
<th>Registration Number</th>
<th>Student Name</th>
<th>Parent/Guardian Name</th>
<th>Home Area</th>
<th>Parent/Guardian Phone</th>
<th>Class</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$empty_classes = array();

$stmt = $conn->prepare("SELECT * FROM tbl_classes");
$stmt->execute();
$classes = $stmt->fetchAll();

foreach ($classes as $value) {
$empty_classes[$value[0]] = $value[1];
}


$stmt = $conn->prepare("SELECT student_id, fname, mname, lname, gender, email, class, display_image, parent_name, home_area, parent_phone FROM tbl_students WHERE class IN ($matches)");
$stmt->execute($students);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row)
{
$studentName = trim($row['fname'].' '.$row['mname'].' '.$row['lname']);
?>

<tr>
<td><?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?></td>
<td><?php echo htmlspecialchars($studentName, ENT_QUOTES, 'UTF-8'); ?></td>
<td><?php echo htmlspecialchars($row['parent_name'] ?? '', ENT_QUOTES, 'UTF-8') ?: '&mdash;'; ?></td>
<td><?php echo htmlspecialchars($row['home_area'] ?? '', ENT_QUOTES, 'UTF-8') ?: '&mdash;'; ?></td>
<td><?php echo htmlspecialchars($row['parent_phone'] ?? '', ENT_QUOTES, 'UTF-8') ?: '&mdash;'; ?></td>
<td><?php echo htmlspecialchars($empty_classes[$row['class']] ?? (string)$row['class'], ENT_QUOTES, 'UTF-8'); ?></td>

<td align="center" width="130">

<textarea style="display:none;" id="fname_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['fname'], ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="mname_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['mname'], ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="lname_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['lname'], ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="gender_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['gender'], ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="email_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="class_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars((string)$row['class'], ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="img_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['display_image'], ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="parent_name_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['parent_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="home_area_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['home_area'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
<textarea style="display:none;" id="parent_phone_<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($row['parent_phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

<a onclick="set_student('<?php echo htmlspecialchars($row['student_id'], ENT_QUOTES, 'UTF-8'); ?>');" class="btn btn-primary btn-sm" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#editModal">Edit</a>
<a onclick="del('accounts/core/drop_student?id=<?php echo rawurlencode($row['student_id']); ?>&img=<?php echo rawurlencode($row['display_image']); ?>', 'Delete Student?');" class="btn btn-danger btn-sm" href="javascript:void(0);">Delete</a>
</td>

</tr>
<?php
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
</div>
</div>

<div class="modal fade" id="editModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="editModalLabel">Edit Student</h5>
</div>
<div class="modal-body">

<form enctype="multipart/form-data" action="accounts/core/update_student" class="app_frm" method="POST" autocomplete="OFF">
<div class="mb-2">
<label class="form-label">First Name</label>
<input id="fname" name="fname" required class="form-control" onkeypress="return lettersOnly(event)" type="text" placeholder="Enter first name">
</div>
<div class="mb-2">
<label class="form-label">Middle Name</label>
<input id="mname" name="mname" required class="form-control" onkeypress="return lettersOnly(event)" type="text" placeholder="Enter middle name">
</div>
<div class="mb-2">
<label class="form-label">Last Name</label>
<input id="lname" name="lname" required class="form-control" onkeypress="return lettersOnly(event)" type="text" placeholder="Enter last name">
</div>
<div class="mb-2">
<label class="form-label">Gender</label>
<select id="gender" class="form-control" name="gender" required>
<option selected disabled value="">Select gender</option>
<option value="Male">Male</option>
<option value="Female">Female</option>
</select>
</div>

<div class="mb-2">
<label class="form-label">Parent/Guardian Name</label>
<input id="parent_name" name="parent_name" class="form-control" type="text" placeholder="Enter parent/guardian name">
</div>
<div class="mb-2">
<label class="form-label">Home Area (Village/Location)</label>
<input id="home_area" name="home_area" class="form-control" type="text" placeholder="Enter home area">
</div>
<div class="mb-2">
<label class="form-label">Parent/Guardian Phone</label>
<input id="parent_phone" name="parent_phone" class="form-control" type="tel" placeholder="Enter parent/guardian phone">
</div>

<div class="mb-2">
<label class="form-label">Select Class</label>
<select id="class" class="form-control select2" name="class" required style="width: 100%;">
<option value="" selected disabled> Select One</option>
<?php
try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT * FROM tbl_classes");
$stmt->execute();
$result = $stmt->fetchAll();

foreach($result as $row)
{
?>
<option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?> </option>
<?php
}

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}
?>
</select>
</div>

<div class="mb-2">
<label class="form-label">Email</label>
<input id="email" name="email" required class="form-control" type="text" placeholder="Enter email address">
</div>

<div class="mb-3">
<label class="form-label">Display Image (Optional)</label>
<input name="image" class="form-control" type="file" accept=".png, .jpg, .jpeg">
</div>

<input type="hidden" name="old_photo" id="photo">
<input type="hidden" name="id" id="id">
<div class="">
<button class="btn btn-primary app_btn" type="submit">Save</button>
<button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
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
<script type="text/javascript" src="https://cdn.datatables.net/v/bs5/dt-1.13.4/datatables.min.js"></script>
<script type="text/javascript">$('#srmsTable').DataTable({"sort" : false});</script>
<script src="select2/dist/js/select2.full.min.js"></script>
<?php require_once('const/check-reply.php'); ?>
<script>

</script>
</body>

</html>
