<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <title>Ajouter des stagiaires</title>
</head>

<body>
    <?php
    require_once 'DataBase.php';
    include_once 'includes/nav.php';
    ?>
    <div class="container my-4">
        <?php  
        if (isset($_GET['ajouter'])) {
            $prenom = htmlspecialchars($_GET['prenom']);
            $nom = htmlspecialchars($_GET['nom']);
            $age = htmlspecialchars($_GET['age']);

            if (!empty($prenom) && !empty($nom) && !empty($age)) {
                $sqlState = $pdo->prepare('INSERT INTO stagaire VALUES (NULL, ?, ?, ?)');
                $success = $sqlState->execute([$prenom, $nom, $age]);
                header('Location: connexion_db.php');
                // var_dump($success);
                /*
                ?>
                <div class="alert alert-success" role="alert">
                    Stagiaire ajouté avec succès !
                    <?php echo "Nom : $nom , prenom : $prenom , age : $age "; ?>
                </div>
                <?php 
                */
            } else {
        ?>
                <div class="alert alert-danger" role="alert">
                    Veuillez remplir tous les champs.
                </div>
        <?php
            }
        }
        ?>
        <form method="get">
            <div class="mb-3">
                <label class="form-label">Prenom </label>
                <input type="text" class="form-control" name="prenom">
            </div>
            <div class="mb-3">
                <label class="form-label">Nom </label>
                <input type="text" class="form-control" name="nom">
            </div>
            <div class="mb-3">
                <label class="form-label">Age </label>
                <input type="number" class="form-control" name="age">
            </div>
            <button type="submit" class="btn btn-primary" name="ajouter">Ajouter</button>
        </form>
    </div>
</body>

</html>
