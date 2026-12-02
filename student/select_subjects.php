<?php
chdir('../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');
if ($res == "1" && $level == "3") {}else{header("location:../");}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['subjects'])) {
    $selected = $_POST['subjects'];
    if (count($selected) != 5) {
        echo "<script>alert('Please select exactly 5 subjects.'); window.location='subjects';</script>";
        exit;
    }

    try {
        $conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Delete existing selections
        $stmt = $conn->prepare("DELETE FROM tbl_student_selected_subjects WHERE student_id = ?");
        $stmt->execute([$account_id]);

        // Insert new selections
        $stmt = $conn->prepare("INSERT INTO tbl_student_selected_subjects (student_id, subject_combination_id) VALUES (?, ?)");
        foreach ($selected as $subj) {
            $stmt->execute([$account_id, $subj]);
        }

        echo "<script>alert('Subjects selected successfully.'); window.location='subjects';</script>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("location:subjects");
}
?>