<?php
// Exemple d'utilisation de sprintf pour formater une chaîne de caractères
// sprintf permet de formater une chaîne de caractères avec des variables
// Cette fonction est très puissante : n'hésitez pas à jeter un œil aux exemples de la documentation officielle !

$recipe = [
    'title' => 'Salade Romaine',
    'recipe' => 'Etape 1 : Lavez la salade ; Etape 2 : euh ...',
    'author' => 'laurene.castor@exemple.com',
];

echo sprintf(
    '%s par "%s" : %s',
    $recipe['title'],
    $recipe['author'],
    $recipe['recipe']
);

// Salade Romaine par "laurene.castor@exemple.com" : Etape 1 : Lavez la salade ; Etape 2 : euh ...
?>





