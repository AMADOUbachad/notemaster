<?php 

    $bdd = new PDO('mysql:host=localhost;dbname=notemaster;charset-utf8','root','');

    if (isset($_POST['validerquestion'])) {
        # code...
        if (!empty($_POST) AND !empty($_POST['nom']) AND !empty($_POST['email']) AND !empty($_POST['question'])) {
            # code...
            $nom = htmlspecialchars($_POST['nom']);
            $email = htmlspecialchars($_POST['email']);
            $question = htmlspecialchars($_POST['question']);

            $envoie = $bdd->prepare('INSERT INTO questions(nom,email,question) VALUES (?,?,?)');
            $envoie->execute(array($nom,$email,$question));
            
            if ($envoie) {
                # code...
                $messagevalid = "Votre question a été envoyé avec succès !";
            } else {
                # code...
                $message = "Votre question n'a pas été envoyé !";
            }
            
        } else {
            $message = "Veuillez remplir les champs !";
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
        <div class="banniere">
            <div class="couvre_banniere">
                <h1>Bienvenue sur NoteMaster</h1>
                <p>Plateforme qui facilite aux parents d'élèves de suivre régulièrement les notes et les moyennes de leurs enfants</p>
                <center><button id="voir-plus-btn">VOIR PLUS</button></center>
            </div>
        </div>
    </div>
    <!-- Header -->

    <!-- Alert -->
    <div class="alert" id="section-a-propos">
        <p>Bientôt la fin des cours scolaires 2023 - 2024</p>
    </div>
    <!-- Alert -->

    <!-- A propos -->
    <div class="propos">
        <div class="img_propos">
            <img src="./images/prop.jpg" alt="">
        </div>
        <div class="txt_propos">
            <div>A PROPOS</div>
            <div class="barre"></div>
            <p>
                Bienvenue sur <strong>NoteMaster</strong>, votre plateforme de gestion des notes dédiée aux élèves et 
                parents de notre établissement scolaire. Nous croyons en l'importance de la transparence 
                et de l'accessibilité dans le suivi des résultats académiques, c'est pourquoi nous avons 
                créé un outil intuitif et convivial pour vous accompagner tout au long de l'année scolaire.
                <br><br>
                <strong>Pour les parents :</strong> NoteMaster vous offre une vision claire et en temps réel des performances 
                académiques de vos enfants. Plus besoin d'attendre les réunions parents-professeurs ou les 
                bulletins trimestriels pour être informé. Avec NoteMaster, 
            </p>
        </div>

        <p style="text-align: justify; padding: 0em 2.5em; line-height: 1.5em;">
        <br>
            vous pouvez suivre les résultats 
            de chaque évaluation, recevoir des alertes en cas de baisse de niveau et consulter les moyennes 
            générales à tout moment. Notre objectif est de faciliter la communication et de renforcer le 
            partenariat entre l'école et la maison pour le bien-être et la réussite de vos enfants.
            <br><br>
            <strong>Pour les élèves :</strong> NoteMaster est votre compagnon quotidien pour rester informé et organisé. 
            Accédez facilement à vos notes et moyennes, suivez vos progrès et identifiez les matières 
            nécessitant un effort supplémentaire. En plus des résultats académiques, NoteMaster vous 
            tient également au courant des événements importants de l'établissement, tels que les réunions
            , les activités parascolaires et les échéances importantes. Nous voulons vous aider à prendre 
            en main votre parcours scolaire avec confiance et autonomie.
            <br><br>
            Chez NoteMaster, nous sommes convaincus que la réussite scolaire passe par une bonne gestion 
            de l'information et une communication fluide entre tous les acteurs de l'éducation. Nous nous 
            engageons à fournir un service fiable, sécurisé et adapté aux besoins de notre communauté scolaire.
            Merci de nous faire confiance et de faire partie de l'aventure NoteMaster. Ensemble, 
            construisons un avenir scolaire prometteur pour nos élèves.
        </p>

    </div>
    
    <!-- A propos -->

    <!-- Questions -->
    <div class="question">
        <div class="couvre_question">
            <div>FOIRE AUX QUESTIONS</div>
            <div class="question_section">
                <div class="question_section_gauche">
                    <?php
                        $recupe = $bdd->prepare('SELECT * FROM questions ORDER BY id DESC LIMIT 5');
                        $recupe->execute(array());
                        while ($recupequestion = $recupe->fetch()) {
                            $_SESSION['question'] = $recupequestion['question'];
                            $_SESSION['nom'] = $recupequestion['nom'];
                        ?>
                        <p>Question : <?= $recupequestion['question'];?></p>
                        <?php 
                        }
                    ?>
                </div>
                <div class="question_section_droit">
                    <form action="" method="post" class="form">
                        <div class="message">
                            <?php 
                                if (isset($message)) {
                                    echo "<script>alert(\"$message\")</script>";
                                }
                            ?>
                        </div>
                        <div class="messagevalid">
                            <?php 
                                if (isset($messagevalid)) {
                                    echo "<script>alert(\"$messagevalid\")</script>";
                                }
                            ?>
                        </div>
                        <input type="text" name="nom" placeholder="Entrez votre nom" class="champ_question">
                        <input type="email" name="email" placeholder="Entrez votre email" class="champ_question">
                        <input type="text" name="question" placeholder="Quelle est votre question ?" class="champ_question">
                        <input type="submit" name="validerquestion" value="ENVOYER MAINTENANT" class="valider_question">
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Questions -->

    <!-- Nos réussites -->
    <div class="titre_cercle">TAUX DE REUSSITES DES EXAMENS</div>
    <div class="box_cercle">
        <div class="content_cercle">
            <div class="circular_progress">
                <span class="progress_value">0%</span>
            </div>
            <span class="cercle_text">CEP</span>
        </div>

        <div class="content_cercle2">
            <div class="circular_progress2">
                <span class="progress_value2">0%</span>
            </div>
            <span class="cercle_text2">BEPC</span>
        </div>

        <div class="content_cercle3">
            <div class="circular_progress3">
                <span class="progress_value3">0%</span>
            </div>
            <span class="cercle_text3">BAC</span>
        </div>
    </div>

    <!-- Nos réussites -->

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
    <!-- Footer -->    
        
    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            document.getElementById('voir-plus-btn').addEventListener('click', () => {
                document.getElementById('section-a-propos').scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const burgerMenu = document.getElementById('burger-menu');
            const navMenu = document.getElementById('nav-menu');

            burgerMenu.addEventListener('click', function () {
                navMenu.classList.toggle('show');
            });
        });
    </script>

    <script src="./js/script.js"></script>
    <script src="./js/script2.js"></script>
    <script src="./js/script3.js"></script>
    <script src="./js/code.js"></script>
    <script src="./js/modal.js"></script>
</body>
</html>