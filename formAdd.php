<?php
// Session ouverte avant la balise html (slide 125)
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="table_container" class="small">
    <!-- Les données partent en POST vers addPerson.php (slides 91 à 93) -->
    <form action="addPerson.php" method="post">
        <div id="form_container">
            <div class="form_group">
                <label class="form_label">Nom:</label>
                <input type="text" name="nom" class="form_field" required>
            </div>
            <div class="form_group">
                <label class="form_label">Prénom:</label>
                <input type="text" name="prenom" class="form_field" required>
            </div>
            <div class="form_group">
                <label class="form_label">Points:</label>
                <input type="number" name="points" class="form_field" required>
            </div>
        </div>
        <div id="container_btn">
            <button type="submit" class="btn-valid">Ajouter</button>
            <!-- Annuler renvoie vers index.php sans envoyer de données -->
            <button type="submit" class="btn-valid" formaction="index.php" formmethod="get" formnovalidate>Annuler</button>
        </div>
    </form>
</div>
</body>
</html>