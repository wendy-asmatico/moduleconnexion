<?php

require_once 'db.php';

function connexion($db) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {

    $sql = 'SELECT pseudo, passwordHash FROM User WHERE email = :email';
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt ->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['passwordHash'])) {
    echo "✅ Connexion réussie !";
    session_start();
    $_SESSION['pseudo'] = $user['pseudo'];
    header('Location: ./page/profil.php');
} else {
    echo "❌ Email ou mot de passe incorrect."; 
        header('Location: index.php');
}
} catch (PDOException $e) {
        echo "❌ Une erreur est survenue, réessayez plus tard.";
        header('Location: index.php');
        
    } 
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    connexion($db);
}
?>