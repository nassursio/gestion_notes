<?php
require 'connectiondatabase.php';
if (!isset($_GET['id'])) die('ID manquant');
$id = (int)$_GET['id'];

// UPDATE
if (!empty($_POST['nom'])) {
    $stmt = $mysqlClient->prepare('UPDATE classes SET Nom_classe = :n WHERE Id = :id');
    $stmt->execute(['n' => $_POST['nom'], 'id' => $id]);
    header('Location: classes.php'); exit;
}

// SELECT current
$stmt = $mysqlClient->prepare('SELECT * FROM classes WHERE Id = :id');
$stmt->execute(['id' => $id]);
$classe = $stmt->fetch(PDO::FETCH_ASSOC);

$titrePage = 'Modifier la classe';
require 'entete.php';
?>
<h2>Modifier la classe</h2>
<form method="POST">
    <label>Libellé</label>
    <input name="nom" value="<?= htmlspecialchars($classe['Nom_classe']) ?>" required>
    <button>Enregistrer</button>
</form>
<?php require 'pied.php'; ?>
