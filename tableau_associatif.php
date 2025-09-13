<?php
// Une bien meilleure façon de stocker une recette !
$recipe = [
    'title' => 'Cassoulet',
    'recipe' => 'Etape 1 : des flageolets, Etape 2 : ...',
    'author' => 'john.doe@exemple.com',
    'enabled' => true,
];

//Il est aussi possible de créer le tableau case par case, comme ceci :
$recipe['title'] = 'Cassoulet';
$recipe['recipe'] = 'Etape 1 : des flageolets, Etape 2 : ...';
$recipe['author'] = 'john.doe@exemple.com';
$recipe['enabled'] = true;

// Affichage d'un tableau associatif
echo $recipe['title']; // Cela affichera : Cassoulet


//Quand utiliser un tableau numéroté et quand utiliser un tableau associatif ?
// Un tableau numéroté est utile lorsque les éléments du tableau sont homogènes et que l'ordre des éléments est important.
// Un tableau associatif est utile lorsque les éléments du tableau sont hétérogènes et que l'ordre des éléments n'est pas important, mais que les clés sont significatives.

//Les tableaux numérotés permettent de stocker une série d'éléments du même type, comme des prénoms. 
// Chaque élément du tableau contiendra alors un prénom.

//Les tableaux associatifs permettent de découper une donnée en plusieurs sous-éléments. 
// Par exemple, une adresse peut être découpée en nom, prénom, nom de rue, ville…
?>