<?php
include('db.php');

if (isset($_POST['submit'])) {
    $subject_name = $_POST['subject_name'];

    $query = "INSERT INTO subjects (name) VALUES ('$subject_name')";
    if (mysqli_query($conn, $query)) {
        echo "Subject added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Subject</title>
</head>
<body>
    <h2>Add Subject</h2>
    <form method="POST">
        <label>Subject Name:</label>
        <input type="text" name="subject_name" required>
        <button type="submit" name="submit">Add Subject</button>
    </form>
</body>
</html>
