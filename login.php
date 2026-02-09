<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password']; // You should hash this in a real application

    $stmt = $pdo->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Here you should verify the password
        // if (password_verify($password, $user['password_hash'])) { // Uncomment when using hashed passwords
        $_SESSION['user_id'] = $user['id'];
        echo "Connexion réussie!";
        // Redirect to the courses page
        header("Location: courses.html");
        exit();
        // } else {
        //     echo "Mot de passe incorrect.";
        // }
    } else {
        echo "Utilisateur non trouvé.";
    }
}
?>