<?php
chdir('../../');
session_start();
require_once('db/config.php');
require_once('const/school.php');
require_once('const/check_session.php');

if ($res == "1" && $level == "2" && isset($_POST['combination']) && isset($_POST['attendance_date'])) {

    $combination = $_POST['combination'];
    $attendance_date = $_POST['attendance_date'];
    $attendance = $_POST['attendance'];

    try {
        $conn = new PDO('mysql:host='.DBHost.';dbname='.DBName.';charset='.DBCharset.';collation='.DBCollation.';prefix='.DBPrefix.'', DBUser, DBPass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get class from combination
        $stmt = $conn->prepare("SELECT class FROM tbl_subject_combinations WHERE id = ?");
        $stmt->execute([$combination]);
        $comb = $stmt->fetchAll();
        
        if(count($comb) > 0) {
            $class_list = unserialize($comb[0][0]);
            $class_id = $class_list[0]; // Use first class

            // Create attendance record
            $stmt = $conn->prepare("INSERT INTO tbl_attendance (teacher_id, subject_combination_id, class_id, attendance_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$account_id, $combination, $class_id, $attendance_date]);
            $attendance_id = $conn->lastInsertId();

            // Save individual attendance records
            foreach($attendance as $student_id => $status) {
                $stmt = $conn->prepare("INSERT INTO tbl_attendance_records (attendance_id, student_id, status) VALUES (?, ?, ?)");
                $stmt->execute([$attendance_id, $student_id, $status]);
            }

            echo "<script>alert('Attendance saved successfully!'); window.location='../../teacher/attendance';</script>";
        } else {
            echo "Error: Subject combination not found.";
        }

    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("location:../../teacher/attendance");
}
?>
