<?php
    $bdd = new PDO('mysql:host=localhost;dbname=notemaster;charset-utf8','root','');

    if (isset($_POST['contact'])) {
        if (!empty($_POST) AND !empty($_POST['nom']) AND !empty($_POST['prenom']) AND !empty($_POST['objet']) AND !empty($_POST['message'])) {
            
            $nom = htmlspecialchars($_POST['nom']);
            $prenom = htmlspecialchars($_POST['prenom']);
            $objet = htmlspecialchars($_POST['objet']);
            $message = htmlspecialchars($_POST['message']);

            $envoie = $bdd->prepare('INSERT INTO contact(nom,prenom,objet,message) VALUES(?,?,?,?)');
            $envoie->execute(array($nom,$prenom,$objet,$message));

            if ($envoie) {
                $msg = "Votre message a été envoyé";
                echo "<script>alert(\"$msg\")</script>";
            } else {
                $msg = "Votre message n'a pas été envoyé";
                echo "<script>alert(\"$msg\")</script>";
            }
            
        } else {
            $msg = "Veuillez remplir les champs";
            echo "<script>alert(\"$msg\")</script>";
        }
    }
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de Contact</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>

    <!-- Header -->
     <div class="header">
        <header id="navbar">
            <div class="logo">NOTEMASTER</div>
            <nav>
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


    <div class="contact-form-container">
        <div class="info-section">
            <div class="logo">CONTACT</div>
            <p class="description">Bienvenue sur notre page de contact. Nous sommes heureux de vous aider. Veuillez remplir le formulaire ci-dessous et nous vous répondrons dès que possible.</p>
            <p class="location">Notre bureau: 123 Rue Exemple, 75000 Paris, France</p>
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.990987889052!2d2.2944813156746995!3d48.85884407928745!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66fdbd599e835%3A0x4f1e0c0a34b6b1b8!2sEiffel%20Tower!5e0!3m2!1sen!2sfr!4v1596468796908!5m2!1sen!2sfr" 
                    width="600" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    aria-hidden="false" 
                    tabindex="0">
                </iframe>
            </div>
        </div>
        <div class="form-section">
            <form action="" method="post">
                <div class="form-group">
                    <label for="nom">Nom:</label>
                    <input type="text" id="nom" name="nom">
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom:</label>
                    <input type="text" id="prenom" name="prenom">
                </div>
                <div class="form-group">
                    <label for="objet">Objet:</label>
                    <input type="text" id="objet" name="objet">
                </div>
                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="10"></textarea>
                </div>
                <input type="submit" name="contact" value="Valider" class="button">
            </form>
        </div>
    </div>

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

    <script src="./js/modal.js"></script>

</body>
</html>
