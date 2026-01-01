<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/calendrier.css">
    <link rel="stylesheet" href="./css/style.css">
    <title>Document</title>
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

    <div class="box-calendrier">
        <div id="section-a-imprimer" class="box">
            <!-- <H1>CALENDRIER SCOLAIRE</H1> -->
            <div class="box-img">
                <img src="./images/calendrier.png" alt="">
            </div>
            <br>
            <div class="box-img">
                <img src="./images/calendrier2.png" alt="">
            </div>
            <br>
            <div class="box-img">
                <img src="./images/calendrier3.png" alt="">
            </div>
            <br>
            <div class="box-img">
                <img src="./images/calendrier4.png" alt="">
            </div>
        </div>

        <button onclick="imprimerPage()" class="button-imprime">Imprimer</button>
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

    <script>
        function imprimerPage() {
            window.print();
        }
    </script>
    <script src="./js/modal.js"></script>
</body>
</html>
