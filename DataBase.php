<?php
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=php' , 'root', '');
    }
    catch (PDOException $e ){
        echo "<p>Erreur:</p>".$e->getMessage();
        die();
    }
?>