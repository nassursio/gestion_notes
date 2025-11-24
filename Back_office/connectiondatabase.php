<?php
// Connexion PDO simple (changer user/password si nécessaire)
try {
    $mysqlClient = new PDO('mysql:host=localhost;dbname=gestion_note;charset=utf8', 'root', '');
    $mysqlClient->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>
