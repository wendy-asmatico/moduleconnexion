<?php

$user = "root";
$pass = "";
$namedb= "ModuleConnexion";
$host = "127.0.0.1";


try {
    $db = new PDO('mysql:host=' . $host . ';dbname=' . $namedb, $user, $pass);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
} catch (PDOException $e) {
    echo "Erreur de connexion";
    return null;

}

?>