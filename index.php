<?php
session_start();
include('db.php');

if (isset($_POST['submit'])) {
    $teacher_name = trim($_POST['teacher_name']);
    $subject_name = trim($_POST['subject_name']);
    $class_name = trim($_POST['class_name']);

    if ($teacher_name == "" || $subject_name == "" || $class_name == "") {
        echo "<script>alert('All fields are required!');</script>";
    } else {
        // Check if teacher exists
        $teacher_query = $conn->prepare("SELECT id FROM teachers WHERE name = ?");
        $teacher_query->bind_param("s", $teacher_name);
        $teacher_query->execute();
        $teacher_query->store_result();
        
        if ($teacher_query->num_rows == 0) {
            $insert_teacher = $conn->prepare("INSERT INTO teachers (name) VALUES (?)");
            $insert_teacher->bind_param("s", $teacher_name);
            $insert_teacher->execute();
            $teacher_id = $insert_teacher->insert_id;
        } else {
            $teacher_query->bind_result($teacher_id);
            $teacher_query->fetch();
        }

        // Check if subject exists
        $subject_query = $conn->prepare("SELECT id FROM subjects WHERE name = ?");
        $subject_query->bind_param("s", $subject_name);
        $subject_query->execute();
        $subject_query->store_result();

        if ($subject_query->num_rows == 0) {
            $insert_subject = $conn->prepare("INSERT INTO subjects (name) VALUES (?)");
            $insert_subject->bind_param("s", $subject_name);
            $insert_subject->execute();
            $subject_id = $insert_subject->insert_id;
        } else {
            $subject_query->bind_result($subject_id);
            $subject_query->fetch();
        }

        // Check if class exists
        $class_query = $conn->prepare("SELECT id FROM classes WHERE name = ?");
        $class_query->bind_param("s", $class_name);
        $class_query->execute();
        $class_query->store_result();

        if ($class_query->num_rows == 0) {
            $insert_class = $conn->prepare("INSERT INTO classes (name) VALUES (?)");
            $insert_class->bind_param("s", $class_name);
            $insert_class->execute();
        }

        // Assign teacher to subject
        $check_assignment = $conn->prepare("SELECT id FROM teacher_subjects WHERE teacher_id = ? AND subject_id = ?");
        $check_assignment->bind_param("ii", $teacher_id, $subject_id);
        $check_assignment->execute();
        $check_assignment->store_result();

        if ($check_assignment->num_rows == 0) {
            $assign_teacher = $conn->prepare("INSERT INTO teacher_subjects (teacher_id, subject_id) VALUES (?, ?)");
            $assign_teacher->bind_param("ii", $teacher_id, $subject_id);
            $assign_teacher->execute();
        }

        echo "<script>alert('Data Added Successfully!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Timetable Generator</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Teacher Timetable Generator</h1>

    <h2>Add Data</h2>
    <form method="POST">
        <label>Teacher Name:</label>
        <input type="text" name="teacher_name" required><br>

        <label>Subject Name:</label>
        <input type="text" name="subject_name" required><br>

        <label>Class Name:</label>
        <input type="text" name="class_name" required><br>

        <button type="submit" name="submit">Add Data</button>
    </form>

    <h2>Generate Timetable</h2>
    <form action="generate_timetable.php" method="POST">
        <button type="submit" name="generate">Generate Timetable</button>
    </form>
</body>
</html>
