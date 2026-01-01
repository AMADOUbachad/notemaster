<?php
    require 'config.php';
    session_start();


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/parents.css">
    <title>Eleves</title>
</head>
<body class="colo">
    <div class="contents_profil">
        <div class="main-content">
            <div class="recherchessss">
                <form action="" method="get">
                    <input type="search" name="recherche" placeholder="Entrez le matricule de l'élève" class="champ_rech" required>
                    <input type="submit" name="valider_recherche" value="Rechercher" class="btn_rech">
                </form>
                <a href="notes.php"><button>Retour</button></a>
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
                                                <th>Moyenne de <br> la matière</th>
                                            </tr>
                                        </thead>
                                        <tbody>";

                            while ($note = $notesStmt->fetch()) {
                                echo "<tr>
                                        <td>Français</td>
                                        <td>" . htmlspecialchars($note['moyenne_francais']) . "</td>
                                        </tr>";
                                echo "<tr>
                                        <td>Anglais</td>
                                        <td>" . htmlspecialchars($note['moyenne_anglais']) . "</td>
                                        </tr>";
                                echo "<tr>
                                        <td>Hist-Géo</td>
                                        <td>" . htmlspecialchars($note['moyenne_hist']) . "</td>
                                        </tr>";
                                echo "<tr>
                                        <td>Maths</td>
                                        <td>" . htmlspecialchars($note['moyenne_maths']) . "</td>
                                        </tr>";
                                // Ajoutez les autres matières ici

                                echo "<tr>
                                        <th>Moyenne Générale :</th>
                                        <th>" . htmlspecialchars($note['moyenne_generale']) . "</th>
                                        </tr>";
                                echo "<tr>
                                        <th>Rang :</th>
                                        <th>" . htmlspecialchars($note['rang']) . "</th>
                                        </tr>";
                                echo "<tr>
                                        <th>Décision :</th>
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
        </div>
    </div>
</body>
</html>