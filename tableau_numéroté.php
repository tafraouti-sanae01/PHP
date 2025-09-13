<?php
// Tableau de recettes
// On peut créer un tableau en PHP avec la syntaxe suivante

$recipes = ['Cassoulet', 'Couscous', 'Escalope Milanaise', 'Salade César',];

// On peut aussi créer un tableau avec des clés associatives
// La fonction array permet aussi de créer un array
$recipes = array('Cassoulet', 'Couscous', 'Escalope Milanaise');


// Vous pouvez aussi créer manuellement le tableau, case par case :
$recipes[0] = 'Cassoulet';
$recipes[1] = 'Couscous';
$recipes[2] = 'Escalope Milanaise';


// Si vous ne voulez pas avoir à écrire vous-même le numéro de la case que vous créez 
// vous pouvez laisser PHP le sélectionner automatiquement en laissant les crochets vides

$recipes[] = 'Cassoulet'; // Créera $recipes[0]
$recipes[] = 'Couscous'; // Créera $recipes[1]
$recipes[] = 'Escalope Milanaise'; // Créera $recipes[2]

// Affichez un tableau numéroté

echo $recipes[1]; // Cela affichera : Couscous

?>