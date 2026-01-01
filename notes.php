<!-- code connexion -->
<?php
require 'config.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['email']) && !empty($_POST['password'])) {
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);

        $stmt = $pdo->prepare('SELECT * FROM parents WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['phone'] = $user['phone'];

            header('Location: parents.php');
            exit();
        } else {
            $message = "Nom d'utilisateur ou mot de passe incorrect";
            echo "<script>alert(\"$message\")</script>";
        }
    } else {
        $message = "Veuillez remplir tous les champs";
        echo "<script>alert(\"$message\")</script>";
    }
}
?>


<!-- Code inscription -->
<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['nom']) && !empty($_POST['email']) && !empty($_POST['phone']) && !empty($_POST['password'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $email = htmlspecialchars($_POST['email']);
        $phone = htmlspecialchars($_POST['phone']);
        $password = password_hash(htmlspecialchars($_POST['password']), PASSWORD_BCRYPT);

        // Vérifier si l'email existe déjà
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM parents WHERE email = ?');
        $stmt->execute([$email]);
        $emailExists = $stmt->fetchColumn();

        if ($emailExists) {
            $message = "Cet email existe déjà";
            echo "<script>alert(\"$message\")</script>";
        } else {
            // Insérer le nouvel utilisateur
            $stmt = $pdo->prepare('INSERT INTO parents (nom, email, phone, password) VALUES (?, ?, ?, ?)');
            if ($stmt->execute([$nom, $email, $phone, $password])) {
                // header('Location: connexion.php');
                // exit();
                $message = "Inscription réussie";
                echo "<script>alert(\"$message\")</script>";
            } else {
                $message = "Inscription échoué";
                echo "<script>alert(\"$message\")</script>";
            }
        }
    } else {
        $message = "Veuillez remplir tous les champs";
        echo "<script>alert(\"$message\")</script>";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./boxicons/css/boxicons.min.css">
    <title>NoteMaster</title>
</head>
<body>

    <!-- Header -->
   <div class="header">
        <header id="navbar">
            <div class="logo">NOTEMASTER</div>
            <button class="burger-menu" id="burger-menu">
                <i class="bx bx-menu"></i>
            </button>
            <nav id="nav-menu">
                <ul>
                    <li><a href="index.php">ACCUEIL</a></li>
                    <li><a href="notes.php">CONSULTEZ-LES NOTES</a></li>
                    <li><a href="calendrier.php">CALENDRIER SCOLAIRE</a></li>
                    <li><a href="contact.php">CONTACT</a></li>
                </ul>
            </nav>
        </header>
    </div>
    <!-- Header -->

    <!-------------------------- Notes -------------------------->

    <div class="contenaire_note">
        <div class="contenaire_note_eleve">
            <img src="./images/eleve.png" alt="">
            <h3>ESPACE ELEVES</h3>
            <p>Consultez facilement vos notes en temps qu'élèves </p>
            <a href="eleves.php"><button class="btn_eleve">CONSULTER EN TANT QU'ELEVE</button></a>
        </div>

        <div class="contenaire_parent">
            <img src="./images/Parent.png" alt="">
            <h3>ESPACE PARENTS</h3>
            <p>Consultez facilement les notes de vos enfants</p>
            <button class="btn_parent" id="open-modal-btn"><a href="#">CONSULTER EN TANT QUE PARENT</a></button>
        </div>
    </div>

    <!-- Modal eleves -->
    <!-- <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Remplissez les champs</h3>
            <form action="" method="post" class="form">
                <input type="search" name="matricule" placeholder="Matricule" class="champ_question" required>
                <input type="text" name="nom_famille" placeholder="Nom de famille" class="champ_question" required>
                <input type="submit" name="valider" value="CONFIRMER" class="valider_question">
            </form>
        </div>
    </div> -->
    
    <!-- <div id="overlay"></div> -->

    <!-- Modal parents connexion-->

    <div id="custom-modal" class="custom-modal">
        <div class="modal-content">
            <span class="custom-close">&times;</span>
            <h3>Connectez-vous !</h3>
            <form action="" method="post" class="form">
                <input type="email" name="email" placeholder="Email" class="champ_question" required>
                <input type="password" name="password" placeholder="Mot de passe" class="champ_question" required>
                <input type="submit" name="valider" value="CONNEXION" class="valider_question">
                <p>Vous n'avez pas de compte ?</p>
                <p><a href="#" id="openModalte">S'inscrire</a></p>
            </form>
        </div>
    </div>

    <div id="custom-overlay"></div>

    <!-- Modal parents inscription -->

    <div id="modalite" class="modal">
        <div class="modal-content">
            <span class="closete">&times;</span>
            <h3>Inscrivez-vous !</h3>
            <form action="" method="post" class="form">
                <input type="text" name="nom" placeholder="Nom" class="champ_question" required>
                <input type="email" name="email" placeholder="Email" class="champ_question" required>
                <input type="number" name="phone" placeholder="Téléphone" class="champ_question" required>
                <input type="password" name="password" placeholder="Mot de passe" class="champ_question" required>
                <input type="submit" name="valider" value="INSCRIPTION" class="valider_question">
                <p>Déjà un compte ?</p>
                <p><a href="#" id="open-modal-btn">Se connecter</a></p>
            </form>
        </div>
    </div>

    <div id="overlayte"></div>

    <!-- Flèche -->

    <a href="#" id="scrollToTop" class="scroll-to-top">↑</a>

    <!-- Footer -->

    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-row">
                <div class="footer-col">
                    <h4>Ressources</h4>
                    <ul>
                        <li><a href="#tutorials">Tutoriels</a></li>
                        <li><a href="#guides">Guides utilisateur</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#help">Centre d'aide</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Suivez-nous</h4>
                    <div class="social-links">
                        <a href="https://facebook.com" target="_blank"><i class="bx bxl-facebook"></i></a>
                        <a href="https://twitter.com" target="_blank"><i class="bx bxl-twitter"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="bx bxl-instagram"></i></a>
                        <a href="https://linkedin.com" target="_blank"><i class="bx bxl-linkedin"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Abonnez-vous</h4>
                    <form action="" method="post" class="subscription-form">
                        <input type="email" name="email" placeholder="Entrez votre email" required>
                        <input type="submit" value="S'abonner">
                    </form>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 NoteMaster. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const burgerMenu = document.getElementById('burger-menu');
            const navMenu = document.getElementById('nav-menu');

            burgerMenu.addEventListener('click', function () {
                navMenu.classList.toggle('show');
            });
        });
    </script>
    <script src="./js/modal.js"></script>
    <script src="./js/modal2.js"></script>
    <script src="./js/modal3.js"></script>

</body>
</html>