<?php

require_once 'db.php';

function inscription($db) {

    $pseudo = trim($_POST['pseudo']);
    $lastname = trim($_POST['lastname']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $passwordHash = password_hash($password, PASSWORD_BCRYPT);

    $verification = $db->prepare('SELECT id FROM User WHERE email = :email');
    $verification->execute(['email' => $email]);

    if ($verification->rowCount() > 0) {
        return "Cet email est déjà utilisé.";
    }

    try {

    $sql = 'INSERT INTO User (pseudo,lastname, name, passwordHash, email) VALUES (:pseudo, :lastname, :name, :passwordHash, :email)';
    $stmt = $db->prepare($sql);

    $stmt->bindParam(':pseudo', $pseudo);
    $stmt->bindParam(':lastname', $lastname);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':passwordHash', $passwordHash);
    $stmt->bindParam(':email', $email);

    if ($stmt->execute()) {
        return "Inscription réussie 🎉 connectez vous <a href='index.php'>ici</a>";

    } else {
        return "Erreur lors de l’inscription.";
    }   } catch (PDOException $e) {
        echo "❌ Une erreur est survenue, réessayez plus tard.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = inscription($db);
    echo "<p>$message</p>";
}
?>

