<?php
$titrePage = "Matières";
require 'connectiondatabase.php';

// AJOUT
if (!empty($_POST['matiere'])) {
    $stmt = $mysqlClient->prepare('INSERT INTO matieres (Nom_matiere) VALUES (:n)');
    $stmt->execute(['n' => $_POST['matiere']]);
    header('Location: matieres.php'); exit;
}

// SUPPRESSION
if (isset($_GET['supprimer'])) {
    $stmt = $mysqlClient->prepare('DELETE FROM matieres WHERE Id = :id');
    $stmt->execute(['id' => (int)$_GET['supprimer']]);
    header('Location: matieres.php'); exit;
}

// LISTE
$matieres = $mysqlClient->query('SELECT * FROM matieres ORDER BY Id')->fetchAll(PDO::FETCH_ASSOC);

$titrePage = 'Matières';
require 'entete.php';
?>
<h2>Ajouter une matière</h2>
<form method="POST">
    <label>Libellé</label>
    <input name="matiere" required>
    <button>Ajouter</button>
</form>

<h2>Liste des matières</h2>
<table >
    <tr><th>ID</th><th>Libellé</th><th>Actions</th></tr>
    <?php foreach ($matieres as $m): ?>
    <tr>
        <td><?= $m['Id'] ?></td>
        <td><?= htmlspecialchars($m['Nom_matiere']) ?></td>
        <td>
            <a href="matieres.edit.php?id=<?= $m['Id'] ?>"><button>Éditer</button></a>
            <a href="?supprimer=<?= $m['Id'] ?>" onclick="return confirm('Supprimer ?')"><button>Supprimer</button></a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'pied.php'; ?>
