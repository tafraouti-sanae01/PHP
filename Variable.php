<?php
$variable1 = 'Mon "nom" est Mathieu';
$variable2 = "Je m'appelle Mathieu";
echo $variable1;
echo "<br />";
echo $variable2;
echo "<br />";
?>

<?php 
// Déclaration d'une variable
$variable = 'Bonjour !';
// Affichage de la variable 
echo $variable; // Affiche : Bonjour !
echo "<br />"; // Saut de ligne     
// Modification de la variable
$variable = 'Au revoir !';      
// Affichage de la variable
echo $variable; // Affiche : Au revoir !
echo "<br />"; // Saut de ligne
// Affichage du type de la variablew
echo gettype($variable); // Affiche : string
echo "<br />"; // Saut de ligne  
// Affichage de la longueur de la variable
echo strlen($variable); // Affiche : 10

echo "<br />"; // Saut de ligne
// Affichage de la variable avec des guillemets doubles
echo "La variable contient : $variable"; // Affiche : La variable contient : Au revoir !

echo "<br />"; // Saut de ligne
// Affichage de la variable avec des guillemets simples
echo 'La variable contient : ' . $variable; // Affiche : La variable contient : Au revoir !
echo "<br />"; // Saut de ligne
// Affichage de la variable avec des guillemets doubles et des guillemets simples
echo "La variable contient : '$variable'"; // Affiche : La variable contient : 'Au revoir !'
echo "<br />"; // Saut de ligne

// Affichage de la variable avec des guillemets simples et des guillemets doubles
echo 'La variable contient : "' . $variable . '"'; // Affiche : La variable contient : "Au revoir !"
echo "<br />"; // Saut de ligne

// Affichage de la variable avec des guillemets doubles et des guillemets simples
echo "La variable contient : \"$variable\""; // Affiche : La variable contient : "
// Au revoir !"
echo "<br />"; // Saut de ligne
// Affichage de la variable avec des guillemets simples et des guillemets doubles
echo 'La variable contient : \'' . $variable . '\''; // Affiche : La
// variable contient : 'Au revoir !'
echo "<br />"; // Saut de ligne
// Affichage de la variable avec des guillemets doubles et des guillemets simples
echo "La variable contient : '$variable'"; // Affiche : La variable contient : 'Au revoir !'
echo "<br />"; // Saut de ligne 

// Affichage de la variable avec des guillemets simples et des guillemets doubles
echo 'La variable contient : "' . $variable . '"'; // Affiche : La variable
// contient : "Au revoir !"
echo "<br />"; // Saut de ligne
// Affichage de la variable avec des guillemets doubles et des guillemets simples
echo "La variable conetient : \"$variable\""; // Affiche : La variable contient : "Au revoir !  
// Affichage de la variable avec des guillemets simples et des guillemets doubles
echo 'La variable contient : \'' . $variable . '\''; // Affiche : La variable contient : 'Au revoir !'