<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $subject = $_POST['subject'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $priority = $_POST['priority'] ?? 'Medium';
    $mode = $_POST['mode'] ?? 'Offline';
    $location = $_POST['location'] ?? '';
    $goal = $_POST['goal'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $estimated_duration = $_POST['estimated_duration'] ?? '';
    $status = 'Pending';

    $sql = "INSERT INTO study_schedule 
        (user_id, subject, start_date, end_date, start_time, end_time, priority, mode, location, goal, notes, estimated_duration, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "issssssssssss",
        $user_id,
        $subject,
        $start_date,
        $end_date,
        $start_time,
        $end_time,
        $priority,
        $mode,
        $location,
        $goal,
        $notes,
        $estimated_duration,
        $status
    );

    if ($stmt->execute()) {
        header("Location: dashboard.php?success=1");
        exit();
    } else {
        die("Execute failed: " . $stmt->error);
    }
}
