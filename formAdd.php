<?php
/* =====================================================================
 * formAdd.php : formulaire d'insertion d'une nouvelle personne
 * index.php --(bouton Ajouter)--> formAdd.php --(Ajouter)--> addPerson.php
 *                                             --(Annuler)--> index.php
 * ===================================================================== */

// Reprise de la session pour lire les erreurs de validation éventuelles (vu dans le slide 125)
session_start();

// Erreurs et anciennes valeurs déposées par addPerson.php si la saisie était invalide
// Opérateur ?? : tableau vide par défaut (forme courte de isset() + ternaire, slide 130)
$errors = $_SESSION["errors"] ?? [];
$old    = $_SESSION["old"] ?? ["nom" => "", "prenom" => "", "points" => ""];
// On les efface de la session après lecture (fonction native non détaillée dans le cours, voir php.net cité au slide 134)
unset($_SESSION["errors"], $_SESSION["old"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="page_container">
        <h2 class="page_title">formAdd.php</h2>

        <?php
        // if + count() : on affiche les erreurs seulement s'il y en a (vu dans les slides 67 et 65)
        if (count($errors) > 0) {
            echo '<ul class="msg_error">';
            // Boucle foreach sur le tableau des erreurs (vu dans le slide 69)
            foreach ($errors as $error) {
                echo "<li>" . htmlspecialchars($error) . "</li>";
            }
            echo "</ul>";
        }
        ?>

        <!-- Formulaire : method="post" envoie les données dans le corps de la requête HTTP,
             action="addPerson.php" désigne le script PHP qui va les traiter (vu dans les slides 6 et 91).
             L'attribut name de chaque champ devient la clé dans $_POST (vu dans le slide 92) -->
        <form action="addPerson.php" method="post">
            <div class="form_group">
                <label class="form_label" for="nom">Nom:</label>
                <input type="text" id="nom" name="nom" class="form_field" required
                       value="<?= htmlspecialchars($old["nom"]) ?>">
            </div>
            <div class="form_group">
                <label class="form_label" for="prenom">Prénom:</label>
                <input type="text" id="prenom" name="prenom" class="form_field" required
                       value="<?= htmlspecialchars($old["prenom"]) ?>">
            </div>
            <div class="form_group">
                <label class="form_label" for="points">Points:</label>
                <input type="number" id="points" name="points" class="form_field" min="0" required
                       value="<?= htmlspecialchars($old["points"]) ?>">
            </div>
            <div class="form_actions">
                <!-- Bouton de type submit : envoie le formulaire (vu dans le slide 6) -->
                <button type="submit" class="btn-primary">Ajouter</button>
                <!-- Annuler : simple lien vers index.php, aucune donnée n'est envoyée -->
                <a href="index.php" class="btn-primary">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
