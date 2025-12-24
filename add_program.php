<?php
require_once('DBconnect.php');
// fetch providers for selection
$providers = $conn->query('SELECT provider_id, name FROM AidProvider');
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Create Program</title></head>
<body>
<?php require_once(__DIR__ . '/inc/header.php'); ?>
<main>
<h1>Create Scholarship Program</h1>
<form method="post" action="insert_program.php">
    Name: <input name="program_name" required><br>
    Provider: <select name="provider_id">
    <?php while($p = $providers->fetch_assoc()){ echo '<option value="'.htmlspecialchars($p['provider_id']).'">'.htmlspecialchars($p['name']).'</option>'; } ?>
    </select><br>
    Description: <textarea name="description"></textarea><br>
    Eligibility income threshold: <input name="eligibility_income_threshold" step="0.01" type="number"><br>
    Eligibility CGPA threshold: <input name="eligibility_cgpa_threshold" step="0.01" type="number"><br>
    Total funds: <input name="total_funds" step="0.01" type="number"><br>
    Start date: <input type="date" name="start_date"><br>
    End date: <input type="date" name="end_date"><br>
    <input type="submit" value="Create">
</form>
<p><a href="show_programs.php">Back</a></p>
</main>
<?php require_once(__DIR__ . '/inc/footer.php'); ?>
</body></html>