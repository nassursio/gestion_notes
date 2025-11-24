<?php
$titrePage = "Classes";
require 'connectiondatabase.php';

// AJOUT
if (!empty($_POST['classe'])) {
    $stmt = $mysqlClient->prepare('INSERT INTO classes (Nom_classe) VALUES (:n)');
    $stmt->execute(['n' => $_POST['classe']]);
    header('Location: classes.php'); exit;
}

// SUPPRESSION
if (isset($_GET['supprimer'])) {
    $stmt = $mysqlClient->prepare('DELETE FROM classes WHERE Id = :id');
    $stmt->execute(['id' => (int)$_GET['supprimer']]);
    header('Location: classes.php'); exit;
}

// LISTE
$classes = $mysqlClient->query('SELECT * FROM classes ORDER BY Id')->fetchAll(PDO::FETCH_ASSOC);

$titrePage = 'Classes';
require 'entete.php';
?>
<h2>Ajouter une classe</h2>
<form method="POST">
    <label>Libellé</label>
    <input name="classe" required>
    <button>Ajouter</button>
</form>

<h2>Liste des classes</h2>
<table >
    <tr><th>ID</th><th>Libellé</th><th>Actions</th></tr>
    <?php foreach ($classes as $c): ?>
    <tr>
        <td><?= $c['Id'] ?></td>
        <td><?= htmlspecialchars($c['Nom_classe']) ?></td>
        <td>
            <a href="classes.edit.php?id=<?= $c['Id'] ?>"><button>Éditer</button></a>
            <a href="?supprimer=<?= $c['Id'] ?>" onclick="return confirm('Supprimer ?')"><button>Supprimer</button></a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php require 'pied.php'; ?>
