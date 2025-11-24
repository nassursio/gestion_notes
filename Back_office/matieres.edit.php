<?php
require 'connectiondatabase.php';
if (!isset($_GET['id'])) die('ID manquant');
$id = (int)$_GET['id'];

// UPDATE
if (!empty($_POST['nom'])) {
    $stmt = $mysqlClient->prepare('UPDATE matieres SET Nom_matiere = :n WHERE Id = :id');
    $stmt->execute(['n' => $_POST['nom'], 'id' => $id]);
    header('Location: matieres.php'); exit;
}

// SELECT current
$stmt = $mysqlClient->prepare('SELECT * FROM matieres WHERE Id = :id');
$stmt->execute(['id' => $id]);
$matiere = $stmt->fetch(PDO::FETCH_ASSOC);

$titrePage = 'Modifier la matière';
require 'entete.php';
?>
<h2>Modifier la matière</h2>
<form method="POST">
    <label>Libellé</label>
    <input name="nom" value="<?= htmlspecialchars($matiere['Nom_matiere']) ?>" required>
    <button>Enregistrer</button>
</form>
<?php require 'pied.php'; ?>
