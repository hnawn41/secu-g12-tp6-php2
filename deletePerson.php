<?php
// Ouverture de la session pour modifier $persons (slide 125)
session_start();

// L'id saisi correspond au numéro affiché dans la colonne N° (slides 76 et 91 à 93)
if (isset($_POST['id'])) {
    $id = (int) $_POST['id']; // conversion en entier (slide 62)

    // Condition : l'id doit exister dans le tableau (slide 67)
    if ($id >= 1 && $id <= count($_SESSION['persons'])) {
        // Retire la ligne et réindexe le tableau (slide 65)
        array_splice($_SESSION['persons'], $id - 1, 1);
    }
}

// Redirection vers index.php (voir TP slide 9)
header('Location: index.php');
exit;