<?php
session_start();
include('db.php');

function generateTimetable($conn) {
    // Fetch classes
    $classes = mysqli_query($conn, "SELECT * FROM classes");

    // Fetch teacher-subject associations
    $teacher_subjects_query = mysqli_query($conn, "SELECT t.id AS teacher_id, t.name AS teacher_name, s.id AS subject_id, s.name AS subject_name FROM teacher_subjects ts JOIN teachers t ON ts.teacher_id = t.id JOIN subjects s ON ts.subject_id = s.id");

    // Organize subjects per teacher
    $teacher_subjects = [];
    while ($row = mysqli_fetch_assoc($teacher_subjects_query)) {
        $teacher_subjects[$row['teacher_id']]['name'] = $row['teacher_name'];
        $teacher_subjects[$row['teacher_id']]['subjects'][] = [
            'id' => $row['subject_id'],
            'name' => $row['subject_name']
        ];
    }

    // Check if data exists
    if (mysqli_num_rows($classes) == 0 || empty($teacher_subjects)) {
        echo "<script>alert('Error: No teachers, subjects, or classes found! Please add data first.'); window.location='index.php';</script>";
        exit();
    }

    $schedule = [];
    $teacher_availability = [];

    // Initialize teacher availability
    foreach ($teacher_subjects as $teacher_id => $teacher) {
        $teacher_availability[$teacher_id] = [
            'total_periods' => 0,
            'daily_periods' => [0, 0, 0, 0, 0] // Monday to Friday
        ];
    }

    while ($class = mysqli_fetch_assoc($classes)) {
        for ($day = 0; $day < 5; $day++) { // Monday to Friday
            for ($period = 0; $period < 6; $period++) { // 6 periods per day
                // Pick an available teacher with valid subjects
                $available_teachers = array_filter($teacher_subjects, function($teacher, $teacher_id) use ($teacher_availability, $day) {
                    return !empty($teacher['subjects']) &&
                           $teacher_availability[$teacher_id]['daily_periods'][$day] < 4 &&
                           $teacher_availability[$teacher_id]['total_periods'] < 20;
                }, ARRAY_FILTER_USE_BOTH);

                if (empty($available_teachers)) continue; // No available teachers left
                
                // Select a random teacher
                $selected_teacher_id = array_rand($available_teachers);
                $selected_teacher = $teacher_subjects[$selected_teacher_id];

                // Pick a subject that the teacher can teach
                $selected_subject = $selected_teacher['subjects'][array_rand($selected_teacher['subjects'])];

                // Assign the teacher and subject
                $schedule[] = [
                    'class' => $class['name'],
                    'day' => $day + 1,
                    'period' => $period + 1,
                    'teacher' => $selected_teacher['name'],
                    'subject' => $selected_subject['name']
                ];

                // Update teacher workload
                $teacher_availability[$selected_teacher_id]['daily_periods'][$day]++;
                $teacher_availability[$selected_teacher_id]['total_periods']++;
            }
        }
    }

    return $schedule;
}

// Handle timetable generation
if (isset($_POST['generate'])) {
    $_SESSION['timetable'] = generateTimetable($conn);
    header("Location: timetable.php");
    exit();
}
?>
