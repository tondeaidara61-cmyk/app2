<?php
session_start();

$email = "";
$password = "";
$erreur = "";
$test = false;
$succes = false;
$database = new mysqli("localhost", "root", "", "site3");
if (!$database) {
     die("Erreur de connexion a la base de donnée .");
}
if (isset($_POST['Connecter'])) {
     $email = trim($_POST['email']);
     $password = trim($_POST['password']);
     $password_crypte = password_hash($password, PASSWORD_DEFAULT);

     $verification_email = $database->prepare("select *  from utilisateur where Email_u = ?;");
     $verification_email->bind_param('s', $email);
     $verification_email->execute();
     $resultat_V_email = $verification_email->get_result();
     if ($resultat_V_email->num_rows == 0) {
          $erreur = "⚠️ Cet email n'a pas de compte !";
          $test = true;
     } else {

          $info_user = $resultat_V_email->fetch_assoc();

          if (password_verify($password, $info_user['Mot_de_passe'])) {
               $_SESSION['nom'] = $info_user['Nom_u'];
               $_SESSION['prenom'] = $info_user['Prenom_u'];
               $_SESSION['date'] = $info_user['date_de_creation'];
               $succes = true;
          } else {
               $erreur = "⚠️ Mot de passe incorrect !";
               $test = true;
          }
     }
     $verification_email->close();
}
$database->close();

if ($succes === true) {
     header('location: accueil.php?from=connexion');
     exit();
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Connexion</title>
     <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>

     <section id="section1">
          <div>
               <h1>
                    Connexion.
               </h1>
          </div>
          <form action="" method="post">
               <label for="email">Email</label> <br>
               <input type="email" id="email" name="email" required placeholder="exemple@gmail.com" value="<?php echo htmlspecialchars($email);  ?>">
               <br>

               <br><br>
               <label for="password">Mot de Passe</label> <br>
               <input type="password" id="password" name="password" required placeholder="Veuillez votre un mot de passe">
               <br> <br>
               <?php if ($test === true): ?>
                    <div id="erreur">
                         <?php echo $erreur; ?>
                    </div>
               <?php endif; ?>
               <br><br>
               <button type="submit" name="Connecter">
                    Connecter
               </button>
               <br><br>
               <p>
                    Vous n'avez pas un compte ?
                    <a href="inscription.php">
                         S'inscrire.
                    </a>
               </p>
          </form>
     </section>

</body>

</html>