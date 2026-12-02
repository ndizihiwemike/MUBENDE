<?php

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$stmt = $conn->prepare("SELECT * FROM tbl_grade_system");
$stmt->execute();
$grades = $stmt->fetchAll();

$stmt = $conn->prepare("SELECT * FROM tbl_division_system");
$stmt->execute();
$divisions = $stmt->fetchAll();


}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}


function get_points($marks) {
$marks_array = $marks;
$grades = $GLOBALS['divisions'];
$points = 0;
foreach ($marks_array as $mark) {

foreach ($grades as $gradee) {

$min_mark = $gradee[1];
$max_mark = $gradee[2];
if ($mark >= $min_mark && $mark <= $max_mark) {
$points = $points + $gradee[5];
}
}
}
return $points;
}

function get_division($marks) {
$the_points = get_points($marks);
$divisions = $GLOBALS['divisions'];
$division = '0';
foreach ($divisions as $divisions_) {
$min_point = intval($divisions_[3]);
$max_point = intval($divisions_[4]);
if ($the_points >= $min_point && $the_points <= $max_point) {
$division = $divisions_[0];
}
}
return $division;
}

function get_class_sort_order($class_name) {
$normalized = strtoupper(trim($class_name));
$mapping = [
1 => ['SENIOR 1', 'S1', 'SENIOR ONE', 'SENIOR I', 'GRADE 10'],
2 => ['SENIOR 2', 'S2', 'SENIOR TWO', 'SENIOR II', 'GRADE 11'],
3 => ['SENIOR 3', 'S3', 'SENIOR THREE', 'SENIOR III'],
4 => ['SENIOR 4', 'S4', 'SENIOR FOUR', 'SENIOR IV'],
5 => ['SENIOR 5', 'S5', 'SENIOR FIVE', 'SENIOR V'],
6 => ['SENIOR 6', 'S6', 'SENIOR SIX', 'SENIOR VI']
];
foreach ($mapping as $order => $patterns) {
foreach ($patterns as $pattern) {
if (stripos($normalized, $pattern) !== false) {
return $order;
}
}
}
return 99;
}

function is_new_curriculum_final_year($class_name) {
$normalized = strtoupper(trim((string) $class_name));
return preg_match('/\b(SENIOR\s*(4|FOUR|IV)|S4|SENIOR\s*(5|FIVE|V)|S5|SENIOR\s*(6|SIX|VI)|S6)\b/i', $normalized) === 1;
}

function get_new_curriculum_class_ids(PDO $conn) {
$stmt = $conn->prepare("SELECT id, name FROM tbl_classes");
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
$ids = [];
foreach ($classes as $class) {
$name = strtoupper($class['name']);
if (preg_match('/\b(SENIOR\s*1|S1|SENIOR\s*ONE|SENIOR\s*I|GRADE\s*10)\b/i', $name)) {
$ids[1] = $class['id'];
}
if (preg_match('/\b(SENIOR\s*2|S2|SENIOR\s*TWO|SENIOR\s*II|GRADE\s*11)\b/i', $name)) {
$ids[2] = $class['id'];
}
if (preg_match('/\b(SENIOR\s*3|S3|SENIOR\s*THREE|SENIOR\s*III)\b/i', $name)) {
$ids[3] = $class['id'];
}
if (preg_match('/\b(SENIOR\s*4|S4|SENIOR\s*FOUR|SENIOR\s*IV)\b/i', $name)) {
$ids[4] = $class['id'];
}
if (preg_match('/\b(SENIOR\s*5|S5|SENIOR\s*FIVE|SENIOR\s*V)\b/i', $name)) {
$ids[5] = $class['id'];
}
if (preg_match('/\b(SENIOR\s*6|S6|SENIOR\s*SIX|SENIOR\s*VI)\b/i', $name)) {
$ids[6] = $class['id'];
}
}
return $ids;
}

function get_student_curriculum_average(PDO $conn, $student_id, $class_name = null) {
$classIds = get_new_curriculum_class_ids($conn);
if (empty($classIds)) {
return null;
}

$normalized = strtoupper(trim((string) $class_name));
$targetIds = $classIds;
if (preg_match('/\b(SENIOR\s*(5|FIVE|V)|S5|SENIOR\s*(6|SIX|VI)|S6)\b/i', $normalized)) {
$targetIds = array_intersect_key($classIds, array_flip([5, 6]));
} elseif (preg_match('/\b(SENIOR\s*(4|FOUR|IV)|S4)\b/i', $normalized)) {
$targetIds = array_intersect_key($classIds, array_flip([1, 2, 3, 4]));
}

if (empty($targetIds)) {
$targetIds = $classIds;
}

$ids = array_values($targetIds);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$sql = "SELECT score FROM tbl_exam_results WHERE student = ? AND class IN ($placeholders)";
$params = array_merge([$student_id], $ids);
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$scores = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);
if (empty($scores)) {
return null;
}
$total = 0;
$count = 0;
foreach ($scores as $score) {
if ($score === null || $score === '') {
continue;
}
$total += floatval($score);
$count++;
}
if ($count === 0) {
return null;
}
return round($total / $count);
}

function get_student_four_year_average(PDO $conn, $student_id, $class_name = null) {
return get_student_curriculum_average($conn, $student_id, $class_name);
}
?>
