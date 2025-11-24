<?php
require 'connectiondatabase.php';
if (!isset($_GET['id'])) die('ID manquant');
$id = (int)$_GET['id'];

// UPDATE
if (!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['classe'])) {
    $stmt = $mysqlClient->prepare('UPDATE eleves SET nom=:nom, prenom=:prenom, Id_classe=:classe WHERE Id=:id');
    $stmt->execute([
        'nom' => strtoupper($_POST['nom']),
        'prenom' => $_POST['prenom'],
        'classe' => (int)$_POST['classe'],
        'id' => $id
    ]);
    header('Location: eleves.php'); exit;
}

// SELECT current
$stmt = $mysqlClient->prepare('SELECT * FROM eleves WHERE Id = :id');
$stmt->execute(['id' => $id]);
$eleve = $stmt->fetch(PDO::FETCH_ASSOC);
$classes = $mysqlClient->query('SELECT * FROM classes ORDER BY Nom_classe')->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Modifier l'élève";
require 'entete.php';
?>
<h2>Modifier l'élève</h2>
<form method="POST">
    <label>Prénom</label>
    <input name="prenom" value="<?= htmlspecialchars($eleve['prenom']) ?>" required>
    <label>Nom</label>
    <input name="nom" value="<?= htmlspecialchars($eleve['nom']) ?>" required>
    <label>Classe</label>
    <select name="classe" required>
        <?php foreach ($classes as $c): ?>
            <option value="<?= $c['Id'] ?>" <?= $c['Id'] == $eleve['Id_classe'] ? 'selected' : '' ?>><?= htmlspecialchars($c['Nom_classe']) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Enregistrer</button>
</form>
<?php require 'pied.php'; ?>
