<?php

try {
    $mysqlClient = new PDO(
        "mysql:host=localhost;dbname=gestion_note;charset=utf8",
        "root",
        ""
    );
} catch(Exception $e) {
    die("Erreur : " . $e->getMessage());
}


$eleves = $mysqlClient->query("SELECT * FROM eleves")->fetchAll();


$eleveId = $_GET['eleve'] ?? null;
$notes = [];

if ($eleveId !== null) {
    $sql = "
        SELECT 
            notes.note,
            notes.date,
            classes.Nom_classe AS classe,
            matieres.Nom_matiere AS matiere
        FROM notes
        JOIN classes ON notes.Id_classe = classes.Id
        JOIN matieres ON notes.Id_matiere = matieres.Id
        WHERE notes.Id_eleve = :id_eleve
    ";
    $req = $mysqlClient->prepare($sql);
    $req->execute(["id_eleve" => $eleveId]);
    $notes = $req->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Notes élèves</title>
</head>
<body>

<h3>Veuillez sélectionner l'élève dont vous souhaitez voir les notes :</h3>

<form method="GET">
    <select name="eleve">
        <?php foreach($eleves as $e): ?>
            <option value="<?= $e["Id"] ?>" <?= ($eleveId == $e["Id"]) ? "selected" : "" ?>>
                <?= $e["prenom"] . " " . $e["nom"] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Voir</button>
</form>

<h2>Notes</h2>

<?php if (empty($notes)): ?>
    <p>Aucune note pour cet élève.</p>
<?php else: ?>
<table border="1">
    <tr>
        <th>Classe</th>
        <th>Matière</th>
        <th>Note</th>
        <th>Date</th>
    </tr>

    <?php foreach($notes as $n): ?>
    <tr>
        <td><?= $n["classe"] ?></td>
        <td><?= $n["matiere"] ?></td>
        <td><?= $n["note"] ?></td>
        <td><?= $n["date"] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

</body>
</html>
