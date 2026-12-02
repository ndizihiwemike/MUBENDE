<?php
chdir('../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
require_once('tcpdf/tcpdf.php');
require_once('const/calculations.php');

// Students can download only their own report; academics can view and print a
// report for a selected student.
$is_student = $res == "1" && $level == "3";
$is_academic = $res == "1" && $level == "1";
if ((!$is_student && !$is_academic) || !isset($_GET['term'])) {
header("location:../");
exit;
}

$term = filter_var($_GET['term'], FILTER_VALIDATE_INT);
if ($term === false || $term < 1) {
header("location:../");
exit;
}

$report_student_id = $account_id;
if ($is_academic) {
    $report_student_id = isset($_GET['student']) ? trim($_GET['student']) : '';
    if ($report_student_id === '') {
        header("location:../");
        exit;
    }
}

try {
$conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($is_academic) {
$stmt = $conn->prepare("SELECT student_id, fname, mname, lname, gender, class, display_image FROM tbl_students WHERE student_id = ?");
$stmt->execute([$report_student_id]);
$student_data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$student_data) {
http_response_code(404);
exit('Student not found.');
}
$account_id = $student_data['student_id'];
$fname = $student_data['fname'];
$mname = $student_data['mname'];
$lname = $student_data['lname'];
$gender = $student_data['gender'];
$class = $student_data['class'];
$img = $student_data['display_image'];
}

$stmt = $conn->prepare("SELECT * FROM tbl_grade_system");
$stmt->execute();
$grading = $stmt->fetchAll();

$stmt = $conn->prepare("SELECT * FROM tbl_terms WHERE id = ?");
$stmt->execute([$term]);
$result = $stmt->fetchAll();

if (count($result) < 1) {
http_response_code(404);
exit('Term not found.');
}

$title = $result[0][1].' Examination Report Card';

$stmt = $conn->prepare("SELECT * FROM tbl_exam_results
LEFT JOIN tbl_classes ON tbl_exam_results.class = tbl_classes.id
WHERE tbl_exam_results.term = ? AND tbl_exam_results.student = ?");
$stmt->execute([$term, $report_student_id]);
$result2 = $stmt->fetchAll();

if (count($result2) < 1) {
http_response_code(404);
exit('Report card not found for the selected student and term.');
}

$class = $result2[0][6];
$is_alevel = (strpos($result2[0][7], 'S5') !== false || strpos($result2[0][7], 'S6') !== false || strpos($result2[0][7], 'Senior 5') !== false || strpos($result2[0][7], 'Senior 6') !== false);
$is_final_year_class = is_new_curriculum_final_year($result2[0][7]);
$four_year_average = null;
$average_year_label = 'AVERAGE LAST 4 YEARS';
if ($is_final_year_class) {
    $four_year_average = get_student_four_year_average($conn, $account_id, $result2[0][7]);
    if (preg_match('/\b(SENIOR\s*(5|FIVE|V)|S5|SENIOR\s*(6|SIX|VI)|S6)\b/i', $result2[0][7])) {
        $average_year_label = 'AVERAGE LAST 2 YEARS';
    }
}

$category = $is_alevel ? 'senior' : 'junior';
$stmt = $conn->prepare("SELECT * FROM tbl_grade_system WHERE category = ? ORDER BY min ASC");
$stmt->execute([$category]);
$grading = $stmt->fetchAll();

// If no grades found for the category, fetch all grades
if (empty($grading)) {
$stmt = $conn->prepare("SELECT * FROM tbl_grade_system ORDER BY min ASC");
$stmt->execute();
$grading = $stmt->fetchAll();
}

}catch(PDOException $e)
{
echo "Connection failed: " . $e->getMessage();
}

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(WBName);
$pdf->SetTitle($title);
$pdf->SetSubject($title);
$pdf->SetKeywords('MTZSS',WBName);

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);


$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
require_once(dirname(__FILE__).'/lang/eng.php');
$pdf->setLanguageArray($l);
}

$pdf->setFontSubsetting(true);
$pdf->SetFont('helvetica', '', 14, '', true);

$pdf->AddPage();
$pdf->setTextShadow(array('enabled'=>true, 'depth_w'=>0.2, 'depth_h'=>0.2, 'color'=>array(196,196,196), 'opacity'=>1, 'blend_mode'=>'Normal'));
if ($img == "DEFAULT") {
$th_img = '<img  width="90" height="90"  src="images/students/'.$gender.'.png">';
}else{
$th_img = '<img width="90" height="90" src="images/students/'.$img.'">';
}

$html = '<table width="100%">
<tr>
<td width="15%"><img src="images/logo/'.WBLogo.'"></td>
<td width="70%" style="text-align:center;">
<h5><b style="font-size:18px;">'.WBName.'</b>
<br>'.($is_alevel ? 'Student Examination Report Card' : 'Student End of Term Report Card').'<br>
'.$result[0][1].'<br>
'.$result2[0][7].'</h5>
</td>
<td width="15%">'.$th_img.'</td>
</tr>
</table>';

$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

$pdf->cell(0, 0, '', 0, 1, 'C');
$html = '<b style="font-size:10pt;">Student Profile</b>';
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
$html = '<table  cellpadding="3" style="margin-bottom:10px;  font-size: 10px; border-collapse: collapse;" width="100%">
<tr>
<td width="20%"><b>REGISTRATION NUMBER</b></td>
<td width="80%">'.$account_id.'</td>
</tr>
<tr>
<td><b>STUDENT NAME</b></td>
<td colspan="5">'.$fname.' '.$mname.' '.$lname.'</td>
</tr>
<tr>
<td><b>EXAMINATION TERM</b></td>
<td colspan="5">'.$result[0][1].'</td>
</tr>
<tr>
<td><b>EXAMINATION CLASS</b></td>
<td colspan="5">'.$result2[0][7].'</td>
</tr>
</table>';

$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

$pdf->cell(0, 0, '', 0, 1, 'C');

$html = '<b style="font-size:10pt;">Examination Results</b>';
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

$htmls = '<table cellpadding="3" border="1" style="margin-bottom:10px;  font-size: 10px; border-collapse: collapse;" width="100%" >
<tr>
<th width="5%"><b>#</b></th>
<th width="35%"><b>SUBJECT</b></th>
<th width="20%"><b>SCORE</b></th>
<th width="20%"><b>GRADE</b></th>
<th width="20%"><b>REMARK</b></th>
</tr>';

$stmt = $conn->prepare("SELECT * FROM tbl_subject_combinations LEFT JOIN tbl_subjects ON tbl_subject_combinations.subject = tbl_subjects.id");
$stmt->execute();
$result = $stmt->fetchAll();
$n = 1;
$tscore = 0;
$t_subjects = 0;
$subssss = array();

foreach ($result as $key => $row) {
$class_list = unserialize($row[1]);

if (in_array($result2[0][6], $class_list))
{
if ($is_alevel) {
    $stmt_sel = $conn->prepare("SELECT COUNT(*) FROM tbl_student_selected_subjects WHERE student_id = ? AND subject_combination_id = ?");
    $stmt_sel->execute([$account_id, $row[0]]);
    if ($stmt_sel->fetchColumn() == 0) continue;
}
$t_subjects++;
$score = 0;
$grd = "N/A";
$rm = "N/A";

$stmt = $conn->prepare("SELECT * FROM tbl_exam_results WHERE class = ? AND subject_combination = ? AND term = ? AND student = ?");
$stmt->execute([$class, $row[0], $term, $account_id]);
$ex_result = $stmt->fetchAll();

if (!empty($ex_result[0][5])) {
$score = $ex_result[0][5];
}
array_push($subssss, $score);

$tscore = $tscore + $score;

if ($score > 0) {
foreach($grading as $grade)
{
if ($score >= $grade[2] && $score <= $grade[3]) {
$grd = $grade[1];
$rm = $grade[4];
break;
}
}
}

$htmls = $htmls.'
<tr>
<td width="5%">'.$n.'</td>
<td width="35%" >'.$row[6].'</td>
<td width="20%" align="center">'.$score.'%</td>
<td width="20%" align="center">'.$grd.'</td>
<td width="20%" align="center">'.$rm.'</td>
</tr>
';
?>

<?php
}

$n++;
}

$htmls = $htmls.'</table>';

$pdf->writeHTMLCell(0, 0, '', '', $htmls, 0, 1, 0, true, '', true);

if ($t_subjects == "0") {
$av = '0';
}else{
$av = round($tscore/$t_subjects);
}

$grd_ = "N/A";
$rm_ = "N/A";

foreach($grading as $grade)
{
if ($av >= $grade[2] && $av <= $grade[3]) {
$grd_ = $grade[1];
$rm_ = $grade[4];
break;
}
}



$html = '<table border="1" cellpadding="3" style="margin-bottom:10px;  font-size: 10px; border-collapse: collapse;" width="100%">
<tr>
<td ><b>TOTAL SCORE</b></td>
<td><b>AVERAGE</b></td>
<td><b>GRADE</b></td>
<td><b>REMARK</b></td>
<td><b>DIVISION</b></td>
<td><b>POINTS</b></td>
';
if (!empty($four_year_average)) {
    $html .= '<td><b>'.$average_year_label.'</b></td>';
}
$html .= '</tr>
<tr>
<td align="center">'.$tscore.'</td>
<td align="center">'.$av.'</td>
<td align="center">'.$grd_.'</td>
<td align="center">'.$rm_.'</td>
<td align="center">'.get_division($subssss).'</td>
<td align="center">'.get_points($subssss).'</td>
';
if (!empty($four_year_average)) {
    $html .= '<td align="center">'.$four_year_average.'</td>';
}
$html .= '</tr>
</table>';

$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

$pdf->cell(0, 0, '', 0, 2, 'C');
$html = '<b style="font-size:10pt;">Grading System</b>';
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
$html = '<table border="1" cellpadding="3" style="margin-bottom:10px;  font-size: 10px; border-collapse: collapse;" width="100%">';

$html = $html.'<tr>';
foreach ($grading as $key => $value) {
$html = $html.'
<td align="center">'.$value[1].'</td>
';
}
$html = $html.'</tr>';

$html = $html.'<tr>';
foreach ($grading as $key => $value) {
$html = $html.'
<td align="center">'.$value[2].'% - '.$value[3].'%</td>
';
}
$html = $html.'</tr>';

$html = $html.'<tr>';
foreach ($grading as $key => $value) {
$html = $html.'
<td align="center">'.$value[4].'</td>
';
}
$html = $html.'</tr>';

$html = $html.'</table>';
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

if (!$is_alevel) {
    $pdf->cell(0, 0, '', 0, 2, 'C');
    $html = '<b style="font-size:10pt;">Class Teacher\'s Remarks</b>';
    $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
    $html = '<table border="1" cellpadding="3" style="margin-bottom:10px;  font-size: 10px; border-collapse: collapse;" width="100%">';
    $html .= '<tr><td height="50"></td></tr>';
    $html .= '<tr><td><b>Signature: ____________________ Date: ' . date('Y-m-d') . '</b></td></tr>';
    $html .= '</table>';
    $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

    $pdf->cell(0, 0, '', 0, 2, 'C');
    $html = '<b style="font-size:10pt;">Head Teacher\'s Remarks</b>';
    $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
    $html = '<table border="1" cellpadding="3" style="margin-bottom:10px;  font-size: 10px; border-collapse: collapse;" width="100%">';
    $html .= '<tr><td height="50"></td></tr>';
    $html .= '<tr><td><b>Signature: ____________________ Date: ' . date('Y-m-d') . '</b></td></tr>';
    $html .= '</table>';
    $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);
}

ob_end_clean();

$pdf->Output($title.'.pdf', $is_student ? 'D' : 'I');
?>
