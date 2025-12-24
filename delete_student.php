<?php
require_once('DBconnect.php');

if(isset($_GET['id'])) {
    $student_id = (string)$_GET['id'];
    $stmt = $conn->prepare("DELETE FROM student WHERE student_id = ?");
    $stmt->bind_param('s', $student_id);
    try {
        $stmt->execute();
        header("Location: admin_dashboard.php");
        exit;
    } catch (Exception $e) {
        echo "Error deleting student: " . $e->getMessage();
    }
}
?>
