<?php
/* =====================================================================
 * addPerson.php : traitement du formulaire formAdd.php
 * Valide les données côté serveur, ajoute la personne dans la session,
 * puis redirige vers index.php avec header('Location: index.php').
 * Ce script n'affiche rien : il ne contient que du PHP.
 * ===================================================================== */

// Reprise de la session : $_SESSION["persons"] est partagé avec index.php (vu dans le slide 125)
session_start();

// Si la session n'a pas encore été initialisée (accès direct à cette page),
// on retourne sur index.php qui crée le tableau $persons (vu dans les slides 130 (isset) et 67 (if))
if (!isset($_SESSION["persons"])) {
    header("Location: index.php");
    exit; // exit arrête le script juste après la redirection (fonction native non détaillée dans le cours, voir php.net cité au slide 134)
}

// $_SERVER["REQUEST_METHOD"] indique la méthode HTTP utilisée (GET/POST) (vu dans le slide 77)
// On n'accepte que POST : un accès direct par l'URL (GET) est renvoyé vers le formulaire
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formAdd.php");
    exit;
}

// Récupération des champs du formulaire via la superglobale $_POST (vu dans les slides 76 et 92)
// trim() supprime les espaces au début et à la fin (vu dans le slide 130)
$nom       = trim($_POST["nom"] ?? "");
$prenom    = trim($_POST["prenom"] ?? "");
$pointsRaw = trim($_POST["points"] ?? "");

// ===== Validation côté serveur (obligatoire, on ne fait jamais confiance au client) =====
$errors = [];

// Comparaison stricte avec une chaîne vide : champ non rempli (vu dans le slide 66)
if ($nom === "") {
    $errors[] = "Le nom est obligatoire."; // ajout à la fin d'un tableau avec [] (vu dans le slide 63)
}
if ($prenom === "") {
    $errors[] = "Le prénom est obligatoire.";
}

// filter_var() avec FILTER_VALIDATE_INT : renvoie l'entier ou false si la valeur
// n'est pas un entier >= 0 (vu dans le slide 133 : Filtres et Validation, pour aller plus loin)
$points = filter_var($pointsRaw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
// Opérateur de comparaison stricte === (valeur ET type) (vu dans le slide 66)
if ($points === false) {
    $errors[] = "Les points doivent être un nombre entier positif.";
}

// S'il y a des erreurs, on revient au formulaire en gardant la saisie (vu dans le slide 67)
if (count($errors) > 0) {
    $_SESSION["errors"] = $errors;
    // Tableau associatif des anciennes valeurs, pour pré-remplir les champs (vu dans le slide 64)
    $_SESSION["old"] = ["nom" => $nom, "prenom" => $prenom, "points" => $pointsRaw];
    header("Location: formAdd.php");
    exit;
}

// ===== Ajout de la nouvelle personne dans le tableau de la session =====
// Ajout d'un tableau associatif à la fin du tableau $_SESSION["persons"] (vu dans les slides 63 et 64)
$_SESSION["persons"][] = [
    "nom"    => $nom,
    "prenom" => $prenom,
    "points" => $points,
];

// Message affiché une seule fois par index.php
// Concaténation de chaînes avec l'opérateur . (vu dans le slide 60)
$_SESSION["message"] = "Personne ajoutée : " . $nom . " " . $prenom . ".";

// Redirection HTTP vers la page principale : header() envoie l'en-tête Location (imposée par l'énoncé du TP, slide 8 ; fonction native, voir php.net cité au slide 134)
header("Location: index.php");
exit;
