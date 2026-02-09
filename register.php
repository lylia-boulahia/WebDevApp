<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstName = $_POST['first_name'];
    $lastName = $_POST['last_name'];
    $email = $_POST['email'];
    $cardNumber = $_POST['card_number'];
    $year = $_POST['year'];

    // Insert into the database
    $stmt = $pdo->prepare("INSERT INTO students (first_name, last_name, email, card_number, year) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$firstName, $lastName, $email, $cardNumber, $year])) {
        echo "Inscription réussie!";
    } else {
        echo "Erreur lors de l'inscription.";
    }
}
?>