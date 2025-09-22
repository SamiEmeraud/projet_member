<?php
require_once 'database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID manquant !");
}

$db = new Database();
$member = $db->selectMemberId($_GET['id']);

if (!$member) {
    die("Membre introuvable !");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un membre</title>
</head>
<body>
    <h1>Modifier un membre</h1>
    <form action="update.php?id=<?= $member['id']; ?>" method="POST">
        <label>Nom :</label>
        <input type="text" name="lastname" value="<?= htmlspecialchars($member['lastname']); ?>" required><br><br>

        <label>Prénom :</label>
        <input type="text" name="firstname" value="<?= htmlspecialchars($member['firstname']); ?>" required><br><br>

        <label>Email :</label>
        <input type="email" name="email" value="<?= htmlspecialchars($member['email']); ?>" required><br><br>

        <label>Ville :</label>
        <input type="text" name="city" value="<?= htmlspecialchars($member['city']); ?>" required><br><br>

        <input type="submit" name="form_update" value="Modifier">
    </form>
    <br>
    <a href="liste.php">Retour à la liste</a>
</body>
</html>