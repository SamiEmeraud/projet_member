<?php
require_once 'database.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un membre</title>
</head>
<body>
    <h1>Ajouter un membre</h1>
    <form action="insert.php" method="POST">
        <label>Nom :</label>
        <input type="text" name="lastname" required><br><br>

        <label>Prénom :</label>
        <input type="text" name="firstname" required><br><br>

        <label>E-mail :</label>
        <input type="email" name="email" required><br><br>

        <label>Ville :</label>
        <input type="text" name="city" required><br><br>

        <input type="submit" name="form_insert" value="Insérer">
    </form>
    <br>
    <a href="liste.php">Voir la liste des membres</a>
</body>
</html>