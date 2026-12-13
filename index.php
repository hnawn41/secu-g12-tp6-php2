<?php
// Démarrage de la session pour retrouver $persons d'une page à l'autre (slide 125)
session_start();

// Tableau associatif $persons : nom, prenom, points (slide 64)
// Il n'est créé qu'à la première visite, ensuite on le lit dans la session (slide 125)
if (!isset($_SESSION['persons'])) {
    $_SESSION['persons'] = [
        ['nom' => 'nom1', 'prenom' => 'prenom1', 'points' => 5],
        ['nom' => 'nom2', 'prenom' => 'prenom2', 'points' => 10],
        ['nom' => 'nom3', 'prenom' => 'prenom3', 'points' => 15],
    ];
}
$persons = $_SESSION['persons'];

// Nombre de lignes avec count (slide 65)
$lignes = count($persons);

// Total des points calculé avec une boucle (slide 69)
$points = 0;
foreach ($persons as $p) {
    $points += $p['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP6 PHP - Persons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="table_container">
    <table>
        <tr>
            <th>N°</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Points</th>
            <th>Select</th>
        </tr>
        <?php
        // Une ligne <tr> générée par personne, le numéro est calculé à chaque affichage (slides 58 et 69)
        foreach ($persons as $i => $p) { ?>
            <tr class="row">
                <td class="col_number"><?php echo $i + 1; ?></td>
                <td class="col_text"><?php echo htmlspecialchars($p['nom']); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($p['prenom']); ?></td>
                <td class="col_number"><?php echo $p['points']; ?></td>
                <td class="col_chkbox"><input type="checkbox"></td>
            </tr>
        <?php } ?>
    </table>

    <div id="container_summary">
        <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
        <p id="p3">Total point(s)= <?php echo $points; ?></p>
    </div>

    <div id="container_btn">
        <form action="dataJson.php" method="get">
            <button type="submit" class="btn-consol">Console Tableau</button>
        </form>
        <form action="formDelete.php" method="get">
            <button type="submit" class="btn-del">Supprimer</button>
        </form>
        <form action="formAdd.php" method="get">
            <button type="submit" class="btn-add">Ajouter</button>
        </form>
    </div>
</div>
</body>
</html>