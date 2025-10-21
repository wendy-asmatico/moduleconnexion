<?php 
?>

<form action="inscription.php" method="POST">
    <h2>Inscription</h2>

<label for="pseudo">Pseudo :</label>
<input type="text" id="pseudo" name="pseudo" required minlength="4" maxlength="50">

<label for="firstname">Prénom :</label>
<input type="text" id="name" name="name" maxlength="100">

<label for="lastname">Nom :</label>
<input type="text" id="lastname" name="lastname" maxlength="100">

    <label for="email_inscription">Email :</label>
    <input type="email" id="email" name="email" required maxlength="100">

    <label for="password_inscription">Mot de passe :</label>
    <input type="password" id="password_inscription" name="password" required minlength="8">
    
    <label for="password_confirm">Confirmer le mot de passe :</label>
    <input type="password" id="password_confirm" name="password_confirm" required>

    <button type="submit">S'inscrire</button>
</form>

<hr>

<form action="connexion.php" method="POST">
    <h2>Connexion</h2>

    <label for="identifier">Email :</label>
    <input type="text" id="email" name="email" required>

    <label for="password_connexion">Mot de passe :</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">Se connecter</button>

</form>