<?php

session_start();

if (!isset($_SESSION['pseudo'])) {
    header('Location: ../connexion.php');
    exit();
}

$user = $_SESSION['pseudo'];


echo "Bonjour $user ";  ?>


<form action="../deconnexion.php" method="post">
        <button type="submit">Se déconnecter</button>
    </form>
