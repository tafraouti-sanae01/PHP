<?php
    $fullname = "Mathieu Nebra";
    // Affichage de la variable fullname
    // En PHP, on peut utiliser les guillemets doubles ou simples pour afficher du texte.
    echo "Bonjour {$fullname} et bienvenue sur le site !";
    echo "<br />";
    echo 'Bonjour {$fullname} et bienvenue sur le site !';
    echo "<br />";
    echo 'Bonjour ' . $fullname . ' et bienvenue sur le site !';
    echo "<br />";
?>
<?php
// On peut aussi utiliser des guillemets doubles pour afficher une variable

echo "Bonjour $fullname et bienvenue sur le site !";
echo "<br />";  
// On peut aussi utiliser des guillemets simples pour afficher une variable
echo 'Bonjour ' . $fullname . ' et bienvenue sur le site !';
echo "<br />";
?> 
