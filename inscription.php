<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Document</title>
     <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>

     <?php
     $nom = "";
     $prenom = "";
     $email = "";
     $password = "";
     $confirmation = "";
     $erreur = "";
     $test = false;
     $succes = false;

     $database = new mysqli("localhost", "root", "", "site3");
     if ($database->connect_error) {
          die("Erreur de connexion : " . $database->connect_error);
     }

     if (isset($_POST['Envoyer'])) {
          $nom = $_POST['nom'];
          $prenom = $_POST['prenom'];
          $email = trim($_POST['email']);
          $password = $_POST['password'];
          $confirmation = $_POST['confirmation'];
          $date = date('Y-m-d');
          $_SESSION['nom'] = $nom;
          $_SESSION['prenom'] = $prenom;
          $verification_email = $database->prepare("select Email_u from utilisateur where Email_u= ?;");
          $verification_email->bind_param("s", $email);
          $verification_email->execute();
          $verification_email->store_result();

          if ($verification_email->num_rows > 0) {

               $erreur = " ⚠️ Cet email est déjà utilisé !";
               $test = true;
               $verification_email->close();
          } else {
               $verification_email->close();

               if ($password != $confirmation) {
                    $erreur = "⚠️ Les mots de passe ne correspondent pas !";
                    $test = true;
               } else {

                    $password_crypte = password_hash($password, PASSWORD_DEFAULT);
                    $data = $database->prepare("insert into utilisateur (Nom_u , Prenom_u , Email_u , Mot_de_passe , date_de_creation) values (?,?,?,?,?);");
                    $data->bind_param('sssss', $nom, $prenom, $email, $password_crypte, $date);
                    $data->execute();

                    $data->close();
                    $database->close();
                    $succes = true;
                    $nom = "";
                    $prenom = "";
                    $email = "";
                    $password = "";
                    $confirmation = "";
                    $erreur = "";
               }
          }
     }

     ?>

     <section id="section2">
          <div>
               <h1>
                    Créer Un Compte.
               </h1>
          </div>
          <form action="" method="post">
               <?php if ($succes == true): ?>
                    <div id="succes">
                         ✅ <?php echo "Compte créé avec succès !"; ?>

                    </div>

               <?php endif; ?>
               <?php if ($test === true): ?>
                    <div id="erreur">
                         <?php echo $erreur; ?>
                    </div>
               <?php endif; ?>

               <label for="nom">Nom</label> <br>
               <input type="text" id="nom" name="nom" required placeholder="Veuillez entrer votre nom" value="<?php echo htmlspecialchars($nom)  ?>">
               <br><br><br>

               <label for="prenom">Prenom</label> <br>
               <input type="text" id="prenom" name="prenom" required placeholder="Veuillez entrer votre prenom" value="<?php echo htmlspecialchars($prenom) ?>">
               <br><br><br>

               <label for="email">Email</label> <br>
               <input type="email" id="email" name="email" required placeholder="exemple@gmail.com" value="<?php echo htmlspecialchars($email); ?>">

               <br><br><br>

               <label for="password">Mot de Passe</label> <br>
               <input type="password" id="password" name="password" required minlength="8" placeholder="Veuillez entrer un mot de passe">
               <br><br><br>

               <label for="confirmation">Confirmation</label> <br>
               <input type="password" id="confirmation" name="confirmation" minlength="8" required placeholder="Veuillez confirmer votre mot de passe">

               <br><br><br>

               <button type="submit" name="Envoyer">
                    Envoyer
               </button>

               <br>
               <p>
                    Déjà un compte ?
                    <a href="connexion.php">
                         Se connecter.
                    </a>
               </p>
          </form>
     </section>
     <?php if ($succes == true) {
          header('Location: accueil.php?from=inscription');
          exit();
     }
     ?>

</body>

</html>