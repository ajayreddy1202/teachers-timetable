<?php
session_start();

if (!isset($_SESSION['timetable'])) {
    echo "<script>alert('No timetable generated!'); window.location='index.php';</script>";
    exit();
}

$timetable = $_SESSION['timetable'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generated Timetable</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Generated Timetable</h1>
    <table border="1">
        <tr>
            <th>Class</th>
            <th>Day</th>
            <th>Period</th>
            <th>Teacher</th>
            <th>Subject</th>
        </tr>
        <?php foreach ($timetable as $entry): ?>
            <tr>
                <td><?php echo $entry['class']; ?></td>
                <td>Day <?php echo $entry['day']; ?></td>
                <td>Period <?php echo $entry['period']; ?></td>
                <td><?php echo $entry['teacher']; ?></td>
                <td><?php echo $entry['subject']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <form action="download_timetable.php" method="post">
        <button type="submit" name="download">Download Report (CSV)</button>
    </form>
    <br>
    <a href="index.php">Go Back</a>
</body>
</html>
