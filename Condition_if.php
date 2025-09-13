<?php
$isAllowedToEnter = "Oui";

// SI on a l'autorisation d'entrer
if ($isAllowedToEnter === "Oui") {
    // instructions à exécuter quand on est autorisé à entrer
    echo "Bienvenue, tu as l'autorisation d'entrer !";
}elseif ($isAllowedToEnter === "Non") {
    echo "Désolé, tu n'as pas l'autorisation d'entrer !";
    // instructions à exécuter quand on n'est pas autorisé à entrer
}else {
    echo "Euh, je ne comprends pas ton choix, tu peux me le rappeler s'il te plaît ?";
}
?>