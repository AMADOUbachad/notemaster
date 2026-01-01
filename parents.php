<?php
require 'config.php';
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

$id = $_SESSION['id'];

$stmt = $pdo->prepare('SELECT * FROM parents WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/parents.css">
    <link rel="stylesheet" href="./css/style.css">
    <title>parents</title>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <header id="navbar">
            <div class="logo">NOTEMASTER</div>
            <nav>
                <ul>
                    <li><a href="index.php">ACCUEIL</a></li>
                    <li><a href="calendrier.php">CALENDRIER SCOLAIRE</a></li>
                    <li><a href="contact.php">CONTACT</a></li>
                </ul>
            </nav>
        </header>
    </div>
    <!-- Header -->

    <div class="content_profil">
        <div class="profile-container">
            <div class="sidebar">
                <img src="./images/user.png" alt="">
                <div class="profile-info">
                    <h2><?= htmlspecialchars($user['nom']) ?></h2>
                    <p>Email : <?= htmlspecialchars($user['email']) ?></p>
                    <p>Tel : <?= htmlspecialchars($user['phone']) ?></p>
                    <a href="deconnexion.php"><button type="submit" class="logout-button">Se déconnecter</button></a>
                </div>
            </div>
            <div class="main-content">
                <div class="recherche">
                    <form action="" method="get">
                        <input type="search" name="recherche" placeholder="Entrez le matricule de l'élève" class="champ_rech" required>
                        <input type="submit" name="valider_recherche" value="Rechercher" class="btn_rech">
                    </form>
                </div>

                <div id="report-card" class="section-to-print">
                    <?php
                    if (isset($_GET['recherche']) && !empty($_GET['recherche'])) {
                        $search = htmlspecialchars($_GET['recherche']);
                        $stmt = $pdo->prepare('SELECT * FROM eleves WHERE matricule = ?');
                        $stmt->execute([$search]);

                        if ($stmt->rowCount() > 0) {
                            $eleve = $stmt->fetch();
                            echo "<div class='student-info'>
                                    <h2>Bulletin Scolaire</h2><br>
                                    <p><strong>Nom et prénom de l'élève:</strong> " . htmlspecialchars($eleve['nom']) . " " . htmlspecialchars($eleve['prenom']) . "</p>
                                    <p><strong>Année Scolaire:</strong> 2023-2024</p>
                                  </div>";

                            $notesStmt = $pdo->prepare('SELECT * FROM notes WHERE id = ?');
                            $notesStmt->execute([$eleve['id']]);

                            if ($notesStmt->rowCount() > 0) {
                                echo "<div class='grades'>
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>MATIÈRE</th>
                                                    <th>Interro 1</th>
                                                    <th>Interro 2</th>
                                                    <th>Devoir 1</th>
                                                    <th>Devoir 2</th>
                                                    <th>Moyenne de <br> la matière</th>
                                                </tr>
                                            </thead>
                                            <tbody>";

                                while ($note = $notesStmt->fetch()) {
                                    echo "<tr>
                                            <td>Français</td>
                                            <td>" . htmlspecialchars($note['intero1_francais']) . "</td>
                                            <td>" . htmlspecialchars($note['intero2_francais']) . "</td>
                                            <td>" . htmlspecialchars($note['devoir1_francais']) . "</td>
                                            <td>" . htmlspecialchars($note['devoir2_francais']) . "</td>
                                            <td>" . htmlspecialchars($note['moyenne_francais']) . "</td>
                                          </tr>";
                                    echo "<tr>
                                            <td>Anglais</td>
                                            <td>" . htmlspecialchars($note['intero1_anglais']) . "</td>
                                            <td>" . htmlspecialchars($note['intero2_anglais']) . "</td>
                                            <td>" . htmlspecialchars($note['devoir1_anglais']) . "</td>
                                            <td>" . htmlspecialchars($note['devoir2_anglais']) . "</td>
                                            <td>" . htmlspecialchars($note['moyenne_anglais']) . "</td>
                                          </tr>";
                                    echo "<tr>
                                            <td>Hist-Géo</td>
                                            <td>" . htmlspecialchars($note['intero1_hist']) . "</td>
                                            <td>" . htmlspecialchars($note['intero2_hist']) . "</td>
                                            <td>" . htmlspecialchars($note['devoir1_hist']) . "</td>
                                            <td>" . htmlspecialchars($note['devoir2_hist']) . "</td>
                                            <td>" . htmlspecialchars($note['moyenne_hist']) . "</td>
                                          </tr>";
                                    echo "<tr>
                                            <td>Maths</td>
                                            <td>" . htmlspecialchars($note['intero1_maths']) . "</td>
                                            <td>" . htmlspecialchars($note['intero2_maths']) . "</td>
                                            <td>" . htmlspecialchars($note['devoir1_maths']) . "</td>
                                            <td>" . htmlspecialchars($note['devoir2_maths']) . "</td>
                                            <td>" . htmlspecialchars($note['moyenne_maths']) . "</td>
                                          </tr>";
                                    // Ajoutez les autres matières ici

                                    echo "<tr>
                                            <th>Moyenne Générale :</th>
                                            <td colspan='4'></td>
                                            <th>" . htmlspecialchars($note['moyenne_generale']) . "</th>
                                          </tr>";
                                    echo "<tr>
                                            <th>Rang :</th>
                                            <td colspan='4'></td>
                                            <th>" . htmlspecialchars($note['rang']) . "</th>
                                          </tr>";
                                    echo "<tr>
                                          <th>Décision :</th>
                                          <td colspan='4'></td>
                                          <th>" . htmlspecialchars($note['decision']) . "</th>
                                        </tr>";
                                }

                                echo "</tbody></table></div>";
                            } else {
                                echo "<p>Aucune note trouvée pour cet élève.</p>";
                            }
                        } else {
                            echo "<p>Aucun élève trouvé avec ce matricule.</p>";
                        }
                    }
                    ?>
                </div>
                <div class="actions">
                    <button id="download-button">Télécharger le Bulletin</button>
                    <button id="print-section-button">Imprimer</button>
                </div>
            </div>
        </div>
    </div>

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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
    <script src="./js/parents.js"></script>
    <script src="./js/modal.js"></script>

</body>
</html>
