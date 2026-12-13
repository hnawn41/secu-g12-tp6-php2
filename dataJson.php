<?php
// Session ouverte avant la balise html (slide 125)
session_start();

$persons = $_SESSION['persons'];
$lignes = count($persons); // slide 65

// Total des points avec une boucle (slide 69)
$points = 0;
foreach ($persons as $p) {
    $points += $p['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="table_container">
    <div id="json_container">
        <?php
        // Encodage des 3 variables en JSON (slide 131)
        echo json_encode([
            'data' => $persons,
            'lignes' => $lignes,
            'points' => $points,
        ]);
        ?>
    </div>
    <div id="container_btn">
        <form action="index.php" method="get">
            <button type="submit" class="btn-valid">Retour</button>
        </form>
    </div>
</div>
</body>
</html>