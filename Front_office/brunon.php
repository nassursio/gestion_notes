/**brunon */


sudmit_test.php
<?php 
require_once(__DIR__.'/variables.php')
?>

<?php
echo "Voici les notes de". $eleves[$_GET['eleve']];
foreach ($etudiants as $etudiant){
    if ($_GET['eleve'] == $etudiant['id']){
        echo $etudiant['classe'];
    }
} 
;?>

<--
test
!>

<?php
/*
 $get_eleve = $_GET;

require_once(__DIR__.'/variables.php')
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Partage de note</title>
    <style>
      table,
      th,
      td {
        padding: 10px;
        border: 1px solid black;
        border-collapse: collapse;
      }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="eleve.php">Eleves</a></li>
        </ul>
    </nav>
    <form action="submit_test.php" method="GET">
        <label>Veuillez selectionner l'élève que vous souhaitez voir ses notes:
        <select name="eleve">
            <?php for ($i=0 ; $i < count($eleves) ; $i++){ ?>
                <option value="<?php echo $i ;?>"><?php echo $eleves[$i] ;?></option>
            <?php };?>
        <input type="submit" value="actualiser" />
    </form>
    </select>
    </label>

</body>
</html>
<?php if (!isset($_GET['eleve'])){
    if ($i==$_GET['eleve']){
        selected }}?>



<?php

$eleves = ["Djanfar SAINDOU","Nassur FAYADHUI","Oumaïr ABDALLAH","Said AHMED","Azaly MAHAVITENY"];

$etudiants = [
    // Djanfar
    [
        'id' => '0',
        'nom' => 'SAINDOU',
        'prenom' => 'Djanfar',
        'classe' => 'SIO2',
        'matiere' => 'CEJM',
        'note' => '10',
        'date' => '10/02/2025',
    ],
    [
        'id' => '0',
        'nom' => 'SAINDOU',
        'prenom' => 'Djanfar',
        'classe' => 'SIO2',
        'matiere' => 'CYBERSECURITE',
        'note' => '5',
        'date' => '13/05/2025',
    ],
    [
        'id' => '0',
        'nom' => 'SAINDOU',
        'prenom' => 'Djanfar',
        'classe' => 'SIO2',
        'matiere' => 'FRANCAIS',
        'note' => '15',
        'date' => '09/06/2025',
    ],
    [
        'id' => '0',
        'nom' => 'SAINDOU',
        'prenom' => 'Djanfar',
        'classe' => 'SIO2',
        'matiere' => 'ANGLAIS',
        'note' => '15',
        'date' => '09/12/2025',
    ],

    // Nassur
    [
        'id' => '1',
        'nom' => 'FAYADHUI',
        'prenom' => 'Nassur',
        'classe' => 'SIO2',
        'matiere' => 'CEJM',
        'note' => '12',
        'date' => '12/02/2025',
    ],
    [
        'id' => '1',
        'nom' => 'FAYADHUI',
        'prenom' => 'Nassur',
        'classe' => 'SIO2',
        'matiere' => 'CYBERSECURITE',
        'note' => '8',
        'date' => '14/05/2025',
    ],
    [
        'id' => '1',
        'nom' => 'FAYADHUI',
        'prenom' => 'Nassur',
        'classe' => 'SIO2',
        'matiere' => 'FRANCAIS',
        'note' => '13',
        'date' => '10/06/2025',
    ],
    [
        'id' => '1',
        'nom' => 'FAYADHUI',
        'prenom' => 'Nassur',
        'classe' => 'SIO2',
        'matiere' => 'ANGLAIS',
        'note' => '14',
        'date' => '11/12/2025',
    ],

    // Oumaïr
    [
        'id' => '2',
        'nom' => 'ABDALLAH',
        'prenom' => 'Oumaïr',
        'classe' => 'SIO2',
        'matiere' => 'CEJM',
        'note' => '9',
        'date' => '15/02/2025',
    ],
    [
        'id' => '2',
        'nom' => 'ABDALLAH',
        'prenom' => 'Oumaïr',
        'classe' => 'SIO2',
        'matiere' => 'CYBERSECURITE',
        'note' => '11',
        'date' => '16/05/2025',
    ],
    [
        'id' => '2',
        'nom' => 'ABDALLAH',
        'prenom' => 'Oumaïr',
        'classe' => 'SIO2',
        'matiere' => 'FRANCAIS',
        'note' => '14',
        'date' => '12/06/2025',
    ],
    [
        'id' => '2',
        'nom' => 'ABDALLAH',
        'prenom' => 'Oumaïr',
        'classe' => 'SIO2',
        'matiere' => 'ANGLAIS',
        'note' => '10',
        'date' => '13/12/2025',
    ],

    // Said
    [
        'id' => '3',
        'nom' => 'AHMED',
        'prenom' => 'Said',
        'classe' => 'SIO2',
        'matiere' => 'CEJM',
        'note' => '15',
        'date' => '18/02/2025',
    ],
    [
        'id' => '3',
        'nom' => 'AHMED',
        'prenom' => 'Said',
        'classe' => 'SIO2',
        'matiere' => 'CYBERSECURITE',
        'note' => '12',
        'date' => '19/05/2025',
    ],
    [
        'id' => '3',
        'nom' => 'AHMED',
        'prenom' => 'Said',
        'classe' => 'SIO2',
        'matiere' => 'FRANCAIS',
        'note' => '16',
        'date' => '15/06/2025',
    ],
    [
        'id' => '3',
        'nom' => 'AHMED',
        'prenom' => 'Said',
        'classe' => 'SIO2',
        'matiere' => 'ANGLAIS',
        'note' => '13',
        'date' => '16/12/2025',
    ],

    // Azaly
    [
        'id' => '4',
        'nom' => 'MAHAVITENY',
        'prenom' => 'Azaly',
        'classe' => 'SIO2',
        'matiere' => 'CEJM',
        'note' => '11',
        'date' => '20/02/2025',
    ],
    [
        'id' => '4',
        'nom' => 'MAHAVITENY',
        'prenom' => 'Azaly',
        'classe' => 'SIO2',
        'matiere' => 'CYBERSECURITE',
        'note' => '7',
        'date' => '21/05/2025',
    ],
    [
        'id' => '4',
        'nom' => 'MAHAVITENY',
        'prenom' => 'Azaly',
        'classe' => 'SIO2',
        'matiere' => 'FRANCAIS',
        'note' => '12',
        'date' => '17/06/2025',
    ],
    [
        'id' => '4',
        'nom' => 'MAHAVITENY',
        'prenom' => 'Azaly',
        'classe' => 'SIO2',
        'matiere' => 'ANGLAIS',
        'note' => '14',
        'date' => '18/12/2025',
    ],
];
?>





 */