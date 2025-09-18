<?php
include('db.php');

if (isset($_POST['submit'])) {
    $class_name = $_POST['class_name'];

    $query = "INSERT INTO classes (name) VALUES ('$class_name')";
    if (mysqli_query($conn, $query)) {
        echo "Class added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Class</title>
</head>
<body>
    <h2>Add Class</h2>
    <form method="POST">
        <label>Class Name:</label>
        <input type="text" name="class_name" required>
        <button type="submit" name="submit">Add Class</button>
    </form>
</body>
</html>
