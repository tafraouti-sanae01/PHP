<?php
$number1 = 2 + 4; // $number prend la valeur 6
echo $number1; // Affiche 6
echo "<br />"; // Saut de ligne
$number2 = 5 - 1; // $number prend la valeur 4
echo $number2; // Affiche 4
echo "<br />";
$number3 = 3 * 5; // $number prend la valeur 15
echo $number3; // Affiche 15
echo "<br />";
$number4 = 10 / 2; // $number prend la valeur 5
echo $number4; // Affiche 5
echo "<br />";


// Allez on rajoute un peu de difficulté
$number5 = 3 * 5 + 1; // $number prend la valeur 16
echo $number5; // Affiche 16
echo "<br />";
$number6 = (1 + 2) * 2; // $number prend la valeur 6
echo $number6; // Affiche 6
echo "<br />";


// On peut aussi utiliser les parenthèses pour forcer l'ordre des opérations
$number = 10;
$result = ($number + 5) * $number; // $result prend la valeur 150
echo $result; // Affiche 150
echo "<br />"; // Saut de ligne


// L'opérateur modulo permet de connaître le reste d'une division
$number7 = 10 % 5; // $number prend la valeur 0 car la division tombe juste
echo $number7; // Affiche 0
echo "<br />"; // Saut de ligne
$number8 = 10 % 3; // $number prend la valeur 1 car il reste 1
echo $number8; // Affiche 1
?>