<?php

//methode 1
// On peut créer plusieurs variables pour stocker les informations de chaque utilisateur
// Chaque variable représente une information spécifique d'un utilisateur, comme son nom, son email, son mot de passe et son âge.

// Premier utilisateur
$userName1 = 'Mickaël Andrieu';
$userEmail1 = 'mickael.andrieu@exemple.com';
$userPassword1 = 'S3cr3t';
$userAge1 = 34;

// Deuxième utilisatrice
$userName2 = 'Laurène Castor';
$userEmail2 = 'laurene.castor@exemple.com';
$userPassword2 = 'P4ssW0rD';
$userAge2 = 28;

// ... et ainsi de suite pour les autres utilisateurs.  

//methode 2
// On peut aussi utiliser un tableau pour regrouper les informations d'un utilisateur
// Un tableau est une structure de données qui permet de stocker plusieurs valeurs sous un même nom de variable.

$user1 = ['Mickaël Andrieu', 'email', 'S3cr3t', 34];

echo $user1[0]; // "Mickaël Andrieu"
echo $user1[1]; // "email"
echo $user1[3]; // 34


//methode 3
// On peut créer un tableau de tableaux pour stocker les informations de plusieurs utilisateurs
// Chaque sous-tableau représente un utilisateur avec ses informations.
// Un tableau de tableaux est une structure de données qui permet de stocker plusieurs tableaux sous un même nom de variable.
// Chaque sous-tableau contient les informations d'un utilisateur, comme son nom, son email, son mot de passe et son âge.
$mickael = ['Mickaël Andrieu', 'mickael.andrieu@exemple.com', 'S3cr3t', 34];
$mathieu = ['Mathieu Nebra', 'mathieu.nebra@exemple.com', 'devine', 33];
$laurene = ['Laurène Castor', 'laurene.castor@exemple.com', 'P4ssw0rD', 28];

$users = [$mickael, $mathieu, $laurene];

echo $users[1][1]; // "mathieu.nebra@exemple.com"
// On peut aussi utiliser une boucle pour parcourir le tableau et afficher les informations de chaque utilisateur
foreach ($users as $user) {
    echo $user[0] . ' - ' . $user[1] . ' - ' . $user[2] . ' - ' . $user[3] . '<br />';
}


//methode 4
// On peut aussi utiliser un tableau associatif pour stocker les informations de chaque utilisateur
// Un tableau associatif est une structure de données qui permet de stocker des paires clé-valeur.
// Chaque clé représente une information spécifique d'un utilisateur, comme son nom, son email, son mot de passe et son âge.
$users = [
    [
        'full_name' => 'Mickaël Andrieu',
        'email' => 'mickael.andrieu@exemple.com',
        'age' => 34,
    ],
    [
        'full_name' => 'Mathieu Nebra',
        'email' => 'mathieu.nebra@exemple.com',
        'age' => 34,
    ],
    [
        'full_name' => 'Laurène Castor',
        'email' => 'laurene.castor@exemple.com',
        'age' => 28,
    ],
];
$lines = 3; // nombre d'utilisateurs dans le tableau
$counter = 0;
while ($counter < $lines) {
    echo $users[$counter]['full_name'] . ' ' . $users[$counter]['email'] . '<br />';
    $counter++;
}



// On peut aussi utiliser une boucle for pour parcourir le tableau et afficher les informations de chaque utilisateur
for ($lines = 0; $lines <= 2; $lines++) {
    echo $users[$lines]['full_name'] . ' ' . $users[$lines]['email'] . '<br />';
}