<?php
require_once 'database.php';

$db = new Database();
$members = $db->selectAllMember();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des membres</title>
</head>
<body>
    <h1>Liste des membres</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Email</th>
            <th>Ville</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($members as $member): ?>
            <tr>
                <td><?= $member['id']; ?></td>
                <td><?= htmlspecialchars($member['lastname']); ?></td>
                <td><?= htmlspecialchars($member['firstname']); ?></td>
                <td><?= htmlspecialchars($member['email']); ?></td>
                <td><?= htmlspecialchars($member['city']); ?></td>
                <td>
                    <a href="edit.php?id=<?= $member['id']; ?>">Modifier</a> |
                    <a href="delete.php?id=<?= $member['id']; ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce membre ?');">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="index.php">Ajouter un nouveau membre</a>
</body>
</html>