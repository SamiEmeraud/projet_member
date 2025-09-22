<?php
require_once 'database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID manquant !");
}

$db = new Database();
if ($db->deleteMemberId($_GET['id'])) {
    header("Location: liste.php");
    exit();
} else {
    echo "Erreur lors de la suppression du membre.";
}
?>