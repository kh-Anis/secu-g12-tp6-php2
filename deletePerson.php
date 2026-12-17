<?php
/* =====================================================================
 * deletePerson.php : traitement du formulaire formDelete.php
 * Valide l'ID côté serveur, supprime la personne de la session,
 * puis redirige vers index.php avec header('Location: index.php').
 * ===================================================================== */

// Reprise de la session (vu dans le slide 125)
session_start();

// Session non initialisée : retour à index.php (vu dans les slides 130 (isset) et 67 (if))
if (!isset($_SESSION["persons"])) {
    header("Location: index.php");
    exit;
}

// On n'accepte que la méthode POST (vu dans le slide 77)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formDelete.php");
    exit;
}

$lignes = count($_SESSION["persons"]);

// Lecture et validation de l'ID : entier compris entre 1 et $lignes
// filter_var() + FILTER_VALIDATE_INT avec min_range / max_range (vu dans le slide 133 : Filtres et Validation, pour aller plus loin)
$id = filter_var(
    trim($_POST["id"] ?? ""),
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1, "max_range" => $lignes]]
);

// ID invalide (vide, pas un entier, hors limites, ou tableau vide) (vu dans le slide 66)
if ($id === false) {
    // Structure conditionnelle if / else (vu dans le slide 67)
    if ($lignes === 0) {
        $_SESSION["errors"] = ["Le tableau est vide, rien à supprimer."];
    } else {
        $_SESSION["errors"] = ["L'ID doit être un entier entre 1 et " . $lignes . "."];
    }
    header("Location: formDelete.php");
    exit;
}

// L'ID affiché commence à 1, alors que les indices du tableau commencent à 0 (vu dans le slide 63)
$index = $id - 1;
$person = $_SESSION["persons"][$index];

// array_splice() retire 1 élément à la position $index et ré-indexe le tableau (0, 1, 2, ...),
// ce qui permet de renuméroter automatiquement les lignes dans index.php (vu dans le slide 65)
array_splice($_SESSION["persons"], $index, 1);

// Message de confirmation (concaténation avec .) (vu dans le slide 60)
$_SESSION["message"] = "Personne n°" . $id . " supprimée : " . $person["nom"] . " " . $person["prenom"] . ".";

// Redirection vers index.php (imposée par l'énoncé du TP, slide 8 ; fonction native, voir php.net cité au slide 134)
header("Location: index.php");
exit;
