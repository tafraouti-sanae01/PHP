<!-- methode 1 -->
<!-- Prenons cet exemple à base de if… else  qui met un booléen $majeur  à vrai ou faux selon l'âge du visiteur -->
<!--
    On peut faire la même chose en deux lignes :
    - On vérifie si l'âge est supérieur ou égal à 18
    - Si c'est le cas, on met $isAdult à true, sinon on le met à false 
-->
<?php
$userAge = 24;

if ($userAge >= 18) {
    $isAdult = true;
}
else {
    $isAdult = false;
}
?>

<!-- methode 2 -->
<!-- On peut faire la même chose en une seule ligne grâce à une structure ternaire -->
<?php
$userAge = 24;

$isAdult = ($userAge >= 18) ? true : false;

// Ou mieux, dans ce cas précis
$isAdult = ($userAge >= 18);
?>

