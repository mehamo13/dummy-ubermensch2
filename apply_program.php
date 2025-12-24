<?php
require_once('DBconnect.php');
if(!isset($_GET['id'])){ header('Location: show_programs.php'); exit; }
$program_id = (int)$_GET['id'];
$stmt = $conn->prepare('SELECT * FROM ScholarshipProgram WHERE program_id = ?');
$stmt->bind_param('i',$program_id); $stmt->execute(); $program = $stmt->get_result()->fetch_assoc();
if(!$program){ echo 'Program not found'; exit; }
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Apply</title></head><body>
<?php require_once(__DIR__ . '/inc/header.php'); ?>
<main>
<h1>Apply to <?php echo htmlspecialchars($program['program_name']); ?></h1>
<form method="post" action="insert_application.php">
    <input type="hidden" name="program_id" value="<?php echo htmlspecialchars($program_id); ?>">
    Student ID: <input name="student_id" required><br>
    Comments: <textarea name="comments"></textarea><br>
    <input type="submit" value="Submit Application">
</form>
<p><a href="show_programs.php">Back</a></p>
</main>
<?php require_once(__DIR__ . '/inc/footer.php'); ?>
</body></html>