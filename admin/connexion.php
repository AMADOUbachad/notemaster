<?php 
  session_start();
  $bdd = new PDO('mysql:host=localhost;dbname=notemaster;charset-utf8','root','');
  
  if (isset($_POST['adminconnexion'])) {
    # code...
    if (!empty($_POST) AND !empty($_POST['email']) AND !empty($_POST['password'])) {
      # code...
      $mail = "admin@gmail.com";
      $mdp = "admin123";

      $email = htmlspecialchars($_POST['email']);
      $password = htmlspecialchars($_POST['password']);
      
      if ($email == $mail AND $password == $mdp) {
        # code...
        $_SESSION['passe'] = $password;
        header('Location: dashbord.php');
      } else {
        # code...
        $message = "Email ou Mot de passe incorrecte !";
      }
      
    }else {
      # code...
      $message = "Veuillez remplir tous les champs !";
    }
  }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Connexion Admin</title>
    <link rel="stylesheet" href="../admin/css/admin.css">
</head>
<body>
    <div class="container">
        <h2>Connexion Admin</h2>
        <div class="message">
          <?php 
            if (isset($message)) {
              # code...
              echo $message;
            }
          ?>
        </div>
        <form action="#" method="post">
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
          </div>
          <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password">
          </div>
          <input type="submit" name="adminconnexion" class="btn" value="Se connecter">
        </form>
      </div>
</body>
</html>
