<?php
session_start();
$nom = $_SESSION['nom'];
$prenom = $_SESSION['prenom'];
$from = $_GET['from'];
if ($from === 'inscription') {
     $message = "✅ Compte créé avec succès !";
} elseif ($from === 'connexion') {
     $date = $_SESSION['date'];
     $message = "👋 Bon retour";
} else {
     header('Location: connexion.php');
     exit();
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Accueil</title>
     <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
     <section id="section1">
          <h1>
               🎉 FÉLICITATIONS ☻ <?php
                                   echo htmlspecialchars($nom) . ' ' . htmlspecialchars($prenom);
                                   ?> !
          </h1>
          <?php
          if ($from === 'connexion') {
               echo '<p>
               Vous avez belle et bien un compte sur le site des bros. <br>
               <pre>  Vous nous avez rejoinds depuis ' .
                    htmlspecialchars($date)  . '
                </pre>
          </p>';
          }
          ?>

          <br>
          <div id="succes">
               <?php
               echo $message;
               ?>

          </div>

          <br><br>

          <p>
               <a href="deconnexion.php" id="deconnexion">Se déconnecter</a>
          </p>
     </section>
</body>

</html>