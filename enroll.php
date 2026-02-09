<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $courseId = $_POST['course_id'];
    $studentId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
    if ($stmt->execute([$studentId, $courseId])) {
        echo "Inscription au cours réussie!";
    } else {
        echo "Erreur lors de l'inscription au cours.";
    }
}
?>