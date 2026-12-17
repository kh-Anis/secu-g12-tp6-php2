<?php
/* =====================================================================
 * formDelete.php : formulaire de suppression d'une personne par son ID
 * index.php --(bouton Supprimer)--> formDelete.php --(Supprimer)--> deletePerson.php
 *                                                  --(Annuler)----> index.php
 * L'ID correspond au numéro (colonne N°) affiché dans index.php.
 * ===================================================================== */

// Reprise de la session (vu dans le slide 125)
session_start();

// Nombre de lignes actuel, pour limiter l'ID saisi (min = 1, max = $lignes)
// Opérateur ?? + count() (vu dans les slides 130 et 65)
$lignes = count($_SESSION["persons"] ?? []);

// Erreurs éventuelles laissées par deletePerson.php (vu dans le slide 125)
$errors = $_SESSION["errors"] ?? [];
unset($_SESSION["errors"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="page_container">
        <h2 class="page_title">formDelete.php</h2>

        <?php
        // Affichage des erreurs avec if + foreach (vu dans les slides 67 et 69)
        if (count($errors) > 0) {
            echo '<ul class="msg_error">';
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            }
            echo "</ul>";
        }
        ?>

        <!-- Formulaire envoyé en POST vers deletePerson.php ; le champ name="id"
             sera lu avec $_POST["id"] (vu dans le slide 92) -->
        <form action="deletePerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="id">ID:</label>
                <input type="number" id="id" name="id" class="form_field"
                       min="1" max="<?= $lignes ?>" required>
            </div>
            <div class="form_actions">
                <button type="submit" class="btn-primary">Supprimer</button>
                <a href="index.php" class="btn-primary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
