<?php
// Session ouverte avant la balise html (slide 125)
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="table_container" class="small">
    <!-- L'id saisi part en POST vers deletePerson.php (slides 91 à 93) -->
    <form action="deletePerson.php" method="post">
        <div id="form_container">
            <div class="form_group">
                <label class="form_label">ID:</label>
                <input type="number" name="id" class="form_field" min="1" required>
            </div>
        </div>
        <div id="container_btn">
            <button type="submit" class="btn-valid">Supprimer</button>
            <!-- Annuler renvoie vers index.php sans envoyer de données -->
            <button type="submit" class="btn-valid" formaction="index.php" formmethod="get" formnovalidate>Annuler</button>
        </div>
    </form>
</div>
</body>
</html>