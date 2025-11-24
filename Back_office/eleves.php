<?php
$titrePage = "Élèves";
require 'connectiondatabase.php';

// AJOUT
if (!empty($_POST['prenom']) && !empty($_POST['nom']) && !empty($_POST['classe'])) {
    $stmt = $mysqlClient->prepare('INSERT INTO eleves (nom, prenom, Id_classe) VALUES (:nom, :prenom, :classe)');
    $stmt->execute([
        'nom' => strtoupper($_POST['nom']),
        'prenom' => $_POST['prenom'],
        'classe' => (int)$_POST['classe']
    ]);
    header('Location: eleves.php'); exit;
}

// SUPPRESSION
if (isset($_GET['supprimer'])) {
    $stmt = $mysqlClient->prepare('DELETE FROM eleves WHERE Id = :id');
    $stmt->execute(['id' => (int)$_GET['supprimer']]);
    header('Location: eleves.php'); exit;
}

// DONNÉES
$classes = $mysqlClient->query('SELECT * FROM classes ORDER BY Nom_classe')->fetchAll(PDO::FETCH_ASSOC);
$eleves = $mysqlClient->query('SELECT eleves.*, classes.Nom_classe FROM eleves LEFT JOIN classes ON eleves.Id_classe = classes.Id ORDER BY eleves.Id')->fetchAll(PDO::FETCH_ASSOC);

$titrePage = 'Élèves';
require 'entete.php';
?>
<h2>Ajouter un élève</h2>
<form method="POST">
    <label>Prénom</label>
    <input name="prenom" required>
    <label>Nom</label>
    <input name="nom" required>
    <label>Classe</label>
    <select name="classe" required>
        <?php foreach ($classes as $c): ?>
            <option value="<?= $c['Id'] ?>"><?= htmlspecialchars($c['Nom_classe']) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Ajouter</button>
</form>

<h2>Liste des élèves</h2>
<table >
    <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Classe</th><th>Actions</th></tr>
    <?php foreach ($eleves as $e): ?>
    <tr>
        <td><?= $e['Id'] ?></td>
        <td><?= htmlspecialchars($e['nom']) ?></td>
        <td><?= htmlspecialchars($e['prenom']) ?></td>
        <td><?= htmlspecialchars($e['Nom_classe']) ?></td>
        <td>
            <a href="eleves.edit.php?id=<?= $e['Id'] ?>"><button>Éditer</button></a>
            <a href="?supprimer=<?= $e['Id'] ?>" onclick="return confirm('Supprimer ?')"><button>Supprimer</button></a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'pied.php'; ?>
