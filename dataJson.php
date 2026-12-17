<?php
/* =====================================================================
 * dataJson.php : affichage du contenu du tableau au format JSON
 * (équivalent serveur du bouton "Console Tableau" du TP4)
 * index.php --(Console Tableau)--> dataJson.php --(Retour)--> index.php
 * ===================================================================== */

// Reprise de la session (vu dans le slide 125)
session_start();

// Les 3 variables à encoder : $persons, $lignes, $points (vu dans le slide 60)
$persons = $_SESSION["persons"] ?? [];
$lignes  = count($persons);

// Total des points avec une boucle foreach (vu dans le slide 69)
$points = 0;
foreach ($persons as $person) {
    $points += $person["points"];
}

// Tableau associatif regroupant les 3 variables (vu dans le slide 64)
$data = [
    "data"   => $persons,
    "lignes" => $lignes,
    "points" => $points,
];

// json_encode() convertit un tableau PHP en chaîne JSON (vu dans le slide 131)
// JSON_UNESCAPED_UNICODE garde les accents lisibles, JSON_PRETTY_PRINT indente le résultat
$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contenu du tableau (JSON)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="page_container">
        <h2 class="page_title">dataJson.php</h2>
        <!-- <pre> conserve les retours à la ligne et l'indentation du JSON -->
        <pre id="json_data"><?= htmlspecialchars($json) ?></pre>
        <div class="form_actions">
            <!-- Bouton Retour : renvoie vers index.php -->
            <a href="index.php" class="btn-primary">Retour</a>
        </div>
    </div>
</body>
</html>
