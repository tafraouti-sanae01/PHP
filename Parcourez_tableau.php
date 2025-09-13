<?php
//Avec la boucle for
/**
 * Déclaration du tableau des recettes
 * Chaque élément du tableau est un tableau numéroté (une recette)
 */
$recipes = [
    ['Cassoulet','[...]','mickael.andrieu@exemple.com',true,],
    ['Couscous','[...]','mickael.andrieu@exemple.com',false,],
];

for ($lines = 0; $lines <= 1; $lines++) {
    echo $recipes[$lines][0]; // Affiche le nom de la recette
    echo ' (' . $recipes[$lines][2] . ')'; // Affiche l'email de l'auteur
}


//Avec la boucle foreach
// Déclaration du tableau des recettes
$recipes = [
    ['Cassoulet','[...]','mickael.andrieu@exemple.com',true,],
    ['Couscous','[...]','mickael.andrieu@exemple.com',false,],
];

foreach ($recipes as $recipe) {
    echo $recipe[0]; // Affichera Cassoulet, puis Couscous
    echo ' (' . $recipe[2] . ')'; // Affichera l'email de l'auteur
}

//L'avantage de foreach , c'est qu'il permet aussi de parcourir les tableaux associatifs.
$recipe = [
    'title' => 'Cassoulet',
    'recipe' => 'Etape 1 : des flageolets, Etape 2 : ...',
    'author' => 'mickael.andrieu@exemple.com',
    'enabled' => true,
];

foreach ($recipe as $value) {
    echo $value; // AFFICHE :   CassouletEtape 1 : des flageolets, Etape 2 : ...mickael.andrieu@exemple.com1
}




$recipes = [
    [
        'title' => 'Cassoulet',
        'recipe' => '',
        'author' => 'mickael.andrieu@exemple.com',
        'is_enabled' => true,
    ],
    [
        'title' => 'Couscous',
        'recipe' => '',
        'author' => 'mickael.andrieu@exemple.com',
        'is_enabled' => false,
    ],
    [
        'title' => 'Escalope milanaise',
        'recipe' => '',
        'author' => 'mathieu.nebra@exemple.com',
        'is_enabled' => true,
    ],
    [
        'title' => 'Salade Romaine',
        'recipe' => '',
        'author' => 'laurene.castor@exemple.com',
        'is_enabled' => false,
    ],
];

foreach($recipes as $recipe) {
    echo $recipe['title'] . ' contribué(e) par : ' . $recipe['author'] . PHP_EOL; 
}

/* Qui produit le résultat suivant :

$ php exemple.php 
Cassoulet contribué(e) par : mickael.andrieu@exemple.com
Couscous contribué(e) par : mickael.andrieu@exemple.com
Escalope milanaise contribué(e) par : mathieu.nebra@exemple.com
Salade Romaine contribué(e) par : laurene.castor@exemple.com
*/


// Exemple de tableau associatif
// Un tableau associatif est un tableau dont les clés sont des chaînes de caractères
$recipe = [
    'title' => 'Salade Romaine',
    'recipe' => 'Etape 1 : Lavez la salade ; Etape 2 : euh ...',
    'author' => 'laurene.castor@exemple.com',
];

foreach($recipe as $property => $propertyValue)
{
    echo '[' . $property . '] vaut ' . $propertyValue . PHP_EOL;
}

/* Qui aura le résultat suivant :

$ php exemple.php 
[title] vaut Salade Romaine
[recipe] vaut Etape 1 : Lavez la salade ; Etape 2 : euh ...
[author] vaut laurene.castor@exemple.com
*/


//Affichez rapidement un tableau avec print_r
