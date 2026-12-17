<?php
/* =====================================================================
 * TP6 - PHP (part 2) : CRUD-Persons côté serveur
 * index.php : page principale (affichage du tableau + résumé + boutons)
 * ===================================================================== */

// Démarrage (ou reprise) de la session : permet de conserver les données
// entre les différentes pages (formAdd.php, addPerson.php, ...) (vu dans les slides 117 à 125)
session_start();

// Tableau (indexé) de tableaux associatifs : chaque personne possède
// les attributs nom, prenom, points (vu dans les slides 63 et 64)
$persons = [
    ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
    ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
    ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
];

// Structure conditionnelle if + isset() : au premier chargement, la session est
// vide, on y copie alors le tableau initial $persons (vu dans les slides 67 et 130)
if (!isset($_SESSION["persons"])) {
    // Variable superglobale $_SESSION (vu dans le slide 76)
    $_SESSION["persons"] = $persons;
}

// Les données à afficher sont celles de la session (elles ont pu être modifiées
// par addPerson.php ou deletePerson.php) (vu dans le slide 125)
$persons = $_SESSION["persons"];

// count() renvoie le nombre d'éléments d'un tableau (vu dans le slide 65)
$lignes = count($persons);

// Calcul du total des points avec une boucle foreach (vu dans le slide 69)
$points = 0;
foreach ($persons as $person) {
    // Opérateur d'affectation combinée += (vu dans le slide 66)
    $points += $person["points"];
}

// Message de confirmation laissé par addPerson.php / deletePerson.php
// Opérateur ?? (null coalescing) : valeur par défaut si la clé n'existe pas (forme courte de isset() + ternaire, slide 130)
$message = $_SESSION["message"] ?? "";
// unset() supprime la variable : le message ne s'affiche qu'une seule fois (fonction native non détaillée dans le cours, voir php.net cité au slide 134)
unset($_SESSION["message"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD-Persons (PHP)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="table_container">
        <?php
        // if : on n'affiche le message que s'il n'est pas vide (vu dans le slide 67)
        if ($message !== "") {
            // echo affiche du texte dans la page HTML générée (vu dans le slide 61)
            // htmlspecialchars() protège contre l'injection de code HTML (XSS) (fonction native non détaillée dans le cours, voir php.net cité au slide 134)
            echo '<p class="msg_success">' . htmlspecialchars($message) . '</p>';
        }
        ?>
        <table id="table_persons">
            <thead>
                <tr>
                    <th class="col_number">N°</th>
                    <th class="col_text">Nom</th>
                    <th class="col_text">Prénom</th>
                    <th class="col_number">Points</th>
                    <th class="col_chkbox">Select</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Boucle foreach avec clé => valeur : $i est l'indice (0, 1, 2, ...) (vu dans le slide 69)
                foreach ($persons as $i => $person) {
                    // Le numéro de ligne est calculé dynamiquement à partir de l'indice (vu dans le slide 66)
                    $num = $i + 1;
                ?>
                <tr class="row">
                    <!-- Balise courte < ?= ... ? > équivalente à < ?php echo ... ? > (vu dans le slide 58) -->
                    <td class="col_number"><?= $num ?></td>
                    <td class="col_text"><?= htmlspecialchars($person["nom"]) ?></td>
                    <td class="col_text"><?= htmlspecialchars($person["prenom"]) ?></td>
                    <td class="col_number"><?= $person["points"] ?></td>
                    <td class="col_chkbox"><input type="checkbox" name="select[]" value="<?= $num ?>"></td>
                </tr>
                <?php
                } // fin du foreach : on peut mélanger PHP et HTML (vu dans les slides 27 et 58)
                ?>
            </tbody>
        </table>

        <!-- Espace résumé : nombre de lignes (p1) et total des points (p3) -->
        <div id="container_summary">
            <!-- Affichage de variables PHP au milieu du HTML (vu dans les slides 58 et 27) -->
            <p id="p1"><?= $lignes ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?= $points ?></p>
        </div>

        <!-- Boutons de contrôle : chaque bouton est un formulaire qui envoie
             une requête HTTP GET vers une autre page PHP (vu dans les slides 80 et 81) -->
        <div id="container_btn">
            <form action="dataJson.php" method="get">
                <button type="submit" class="btn-consol">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="get">
                <button type="submit" class="btn-del">Supprimer</button>
            </form>
            <form action="formAdd.php" method="get">
                <button type="submit" class="btn-add">Ajouter</button>
            </form>
        </div>
    </div>
</body>
</html>
