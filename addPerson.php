<?php
// Ouverture de la session pour modifier $persons (slide 125)
session_start();

// Récupération des données envoyées en POST (slides 76 et 91 à 93)
// trim retire les espaces autour des chaînes (slide 130)
$nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
$prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
$points = isset($_POST['points']) ? trim($_POST['points']) : '';

// Validation côté serveur (slides 67 et 130) :
if ($nom !== '' && $prenom !== '' && is_numeric($points) && $points >= 0) {
    // Ajout d'une personne à la fin du tableau associatif (slides 64 et 65)
    // (int) convertit les points en entier (slide 62)
    $_SESSION['persons'][] = [
        'nom' => $nom,
        'prenom' => $prenom,
        'points' => (int) $points,
    ];
    // Redirection vers index.php (voir TP slide 8)
    header('Location: index.php');
} else {
    // Données invalides : on revient au formulaire
    header('Location: formAdd.php');
}
exit;