
<?php
require_once 'database.php';

if (isset($_POST['form_insert'])) {
    $db = new Database();

    $data = [
        'lastname' => htmlspecialchars($_POST['lastname']),
        'firstname' => htmlspecialchars($_POST['firstname']),
        'email' => htmlspecialchars($_POST['email']),
        'city' => htmlspecialchars($_POST['city']),
    ];

    if ($db->addMember($data)) {
        header("Location: liste.php");
        exit();
    } else {
        echo "Erreur lors de l'insertion du membre.";
    }
}
?>