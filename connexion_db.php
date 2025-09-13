<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
  <title>Document</title>
</head>

<body>
  <?php
  require_once 'DataBase.php';
  include_once 'includes/nav.php';
  $sqlState = $pdo->query('SELECT * FROM stagaire');
  $stagaire = $sqlState->fetchAll(PDO::FETCH_ASSOC);
  // Methode 1 
  /* echo "<pre>";
        print_r($stagaire);
        echo "</pre>"; */
  ?>
  <!-- Methode 2 -->
  <div class="container my-4">
    <a href="ajouter.php" class="btn btn-success btn-sm link float-end">Ajouter des stagaires </a>
    <h1 class="text-right">Liste des Stagiaires</h1>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">id</th>
          <th scope="col">Prenom</th>
          <th scope="col">Nom</th>
          <th scope="col">Age</th>
        </tr>
      </thead>
      <tbody>

        <?php
        foreach ($stagaire as $value) {
          echo "
            <tr>
                <td>" . $value['id'] . "</td>
                <td>" . $value['prenom'] . "</td>
                <td>" . $value['nom'] . "</td>
                <td >" . $value['age'] . "</td>
            </tr>
            ";
        }
        ?>
      </tbody>
    </table>

    <!-- Methode 3 -->
    <table class="table">
      <thead>
        <tr>
          <th scope="col">id</th>
          <th scope="col">Prenom</th>
          <th scope="col">Nom</th>
          <th scope="col">Age</th>
          <th scope="col">Operation</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($stagaire as $value) { ?>
          <tr>
            <td><?= $value['id'] ?></td>
            <td><?= $value['prenom'] ?></td>
            <td><?= $value['nom'] ?></td>
            <td>
              <?php
              // < 20 : success(green)
              // > 20 : warning(orange)
              // > 30 : danger(red)
              if ($value['age'] < 20) {
                echo '<span class="badge rounded-pill bg-success ">' . $value['age'] . '</span>';
              } elseif ($value['age'] >= 20 && $value['age'] < 30) {
                echo '<span class="badge rounded-pill bg-warning ">' . $value['age'] . '</span>';
              } else {
                echo '<span class="badge rounded-pill bg-danger ">' . $value['age'] . '</span>';
              }
              ?>
            </td>
            <td>
              <from method="post">
                <input class="btn btn-primary btn-sm " type="submit" value="Modifier" name="modifier">
                <input class="btn btn-danger btn-sm  " type="submit" value="Supprimer" name="supprimer">
              </from>
            </td>
          </tr>
        <?php } ?>

      </tbody>
    </table>


    <?php
    require_once 'DataBase.php';
    $sqlState = $pdo->query('SELECT * FROM stagaire');
    $stagaire = $sqlState->fetchAll(PDO::FETCH_OBJ);
    // Methode 4
    echo "<pre>";
    print_r($stagaire);
    echo "</pre>";
    ?>
    <!-- Methode 5 -->
    <table class="table">
      <thead>
        <tr>
          <th scope="col">id</th>
          <th scope="col">Prenom</th>
          <th scope="col">Nom</th>
          <th scope="col">Age</th>
          <th scope="col">Operation</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($stagaire as $value) { ?>
          <tr>
            <td><?= $value->id ?></td>
            <td><?= $value->prenom ?></td>
            <td><?= $value->nom ?></td>
            <td>
              <?php
              // < 20 : success(green)
              // > 20 : warning(orange)
              // > 30 : danger(red)
              if ($value->age < 20) {
                $color='bg-success';
              } elseif ($value->age >= 20 && $value->age < 30) {
                $color=' bg-warning';
              } else {
                $color=' bg-danger ';
              }
              ?>
              <span class="badge rounded-pill <?= $color?> "><?= $value->age ?></td>
            <td>
              <from method="post">
                <input class="btn btn-primary btn-sm " type="submit" value="Modifier" name="modifier">
                <input class="btn btn-danger btn-sm  " type="submit" value="Supprimer" name="supprimer">
              </from>
            </td>
          </tr>
        <?php } ?>

      </tbody>
    </table>
</body>

</html>