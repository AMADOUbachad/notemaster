<?php 
    session_start();
    $bdd = new PDO('mysql:host=localhost;dbname=notemaster;charset=utf8', 'root', '');

    if (!$_SESSION['passe']) {
        header('Location: connexion.php');
        exit(); // Assure que le script s'arrête ici après la redirection
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../admin/css/plus.css">
    <title>Plus d'information</title>
</head>
<body>
    <div class="content">
    <a href="dashbord.php"><button class="retour">Retour</button></a>
        <?php 
            if (isset($_GET['id'])) {
                $id = $_GET['id'];

                $recupeleveinfo = $bdd->prepare('SELECT eleves.*, classes.*, notes.* 
                                                    FROM eleves
                                                    INNER JOIN classes ON eleves.classe_id = classes.id 
                                                    INNER JOIN notes ON notes.id = eleves.id
                                                    WHERE eleves.id = ?');
                $recupeleveinfo->execute(array($id));
                while ($infoeleve = $recupeleveinfo->fetch()) {
                    $_SESSION['matricule'] = $infoeleve['matricule'];
                    $_SESSION['nom'] = $infoeleve['nom'];
                    $_SESSION['prenom'] = $infoeleve['prenom'];
                    $_SESSION['nom_classe'] = $infoeleve['nom_classe'];
                    $_SESSION['naissance'] = $infoeleve['naissance'];

                    $_SESSION['intero1_francais'] = $infoeleve['intero1_francais'];
                    $_SESSION['intero2_francais'] = $infoeleve['intero2_francais'];
                    $_SESSION['devoir1_francais'] = $infoeleve['devoir1_francais'];
                    $_SESSION['devoir2_francais'] = $infoeleve['devoir2_francais'];
                    $_SESSION['moyenne_francais'] = $infoeleve['moyenne_francais'];
                    
                    $_SESSION['intero1_anglais'] = $infoeleve['intero1_anglais'];
                    $_SESSION['intero2_anglais'] = $infoeleve['intero2_anglais'];
                    $_SESSION['devoir1_anglais'] = $infoeleve['devoir1_anglais'];
                    $_SESSION['devoir2_anglais'] = $infoeleve['devoir2_anglais'];
                    $_SESSION['moyenne_anglais'] = $infoeleve['moyenne_anglais'];

                    $_SESSION['intero1_hist'] = $infoeleve['intero1_hist'];
                    $_SESSION['intero2_hist'] = $infoeleve['intero2_hist'];
                    $_SESSION['devoir1_hist'] = $infoeleve['devoir1_hist'];
                    $_SESSION['devoir2_hist'] = $infoeleve['devoir2_hist'];
                    $_SESSION['moyenne_hist'] = $infoeleve['moyenne_hist'];

                    $_SESSION['intero1_maths'] = $infoeleve['intero1_maths'];
                    $_SESSION['intero2_maths'] = $infoeleve['intero2_maths'];
                    $_SESSION['devoir1_maths'] = $infoeleve['devoir1_maths'];
                    $_SESSION['devoir2_maths'] = $infoeleve['devoir2_maths'];
                    $_SESSION['moyenne_maths'] = $infoeleve['moyenne_maths'];

                    $_SESSION['moyenne_generale'] = $infoeleve['moyenne_generale'];
                    $_SESSION['rang'] = $infoeleve['rang'];
                    $_SESSION['decision'] = $infoeleve['decision'];
                ?>

        <div class="info_eleve">
            <div>
                <div class="donne_eleve">
                    <p><b>Matricule :</b></p>
                    <p><?= $infoeleve['matricule']; ?></p>
                </div>
                <div class="donne_eleve">
                    <p><b>Nom :</b></p>
                    <p><?= $infoeleve['nom']; ?></p>
                </div>
                <div class="donne_eleve">
                    <p><b>Prénom(s) :</b></p>
                    <p><?= $infoeleve['prenom']; ?></p>
                </div>
                <div class="donne_eleve">
                    <p><b>Classe :</b></p>
                    <p><?= $infoeleve['nom_classe']; ?></p>
                </div>
                <div class="donne_eleve">
                    <p><b>Date de naissance :</b></p>
                    <p><?= $infoeleve['naissance']; ?></p>
                </div>
            </div>
            <div>
                <div class="donne_eleve">
                    <p><b>Moyenne Générale :</b></p>
                    <p><?= $infoeleve['moyenne_generale']; ?></p>
                </div>
                <div class="donne_eleve">
                    <p><b>Rang :</b></p>
                    <p><?= $infoeleve['rang']; ?></p>
                </div>
                <div class="donne_eleve">
                    <p><b>Décision :</b></p>
                    <p><?= $infoeleve['decision']; ?></p>
                </div>
            </div>
        </div>
        <br>
        <table>
            <thead>
                <tr>
                    <th>MATIERES</th>
                    <th>Interro 1</th>
                    <th>Interro 2</th>
                    <th>Devoir 1</th>
                    <th>Devoir 2</th>
                    <th>Moyenne de <br> la matière</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th style="text-align:center;">Francais</th>
                    <td><?= $infoeleve['intero1_francais']; ?></td>
                    <td><?= $infoeleve['intero2_francais']; ?></td>
                    <td><?= $infoeleve['devoir1_francais']; ?></td>
                    <td><?= $infoeleve['devoir2_francais']; ?></td>
                    <td><?= $infoeleve['moyenne_francais']; ?></td>
                </tr>
                <tr>
                    <th style="text-align:center;">Anglais</th>
                    <td><?= $infoeleve['intero1_anglais']; ?></td>
                    <td><?= $infoeleve['intero2_anglais']; ?></td>
                    <td><?= $infoeleve['devoir1_anglais']; ?></td>
                    <td><?= $infoeleve['devoir2_anglais']; ?></td>
                    <td><?= $infoeleve['moyenne_anglais']; ?></td>
                </tr>
                <tr>
                    <th style="text-align:center;">Hist-Geo</th>
                    <td><?= $infoeleve['intero1_hist']; ?></td>
                    <td><?= $infoeleve['intero2_hist']; ?></td>
                    <td><?= $infoeleve['devoir1_hist']; ?></td>
                    <td><?= $infoeleve['devoir2_hist']; ?></td>
                    <td><?= $infoeleve['moyenne_hist']; ?></td>
                </tr>
                <tr>
                    <th style="text-align:center;">Maths</th>
                    <td><?= $infoeleve['intero1_maths']; ?></td>
                    <td><?= $infoeleve['intero2_maths']; ?></td>
                    <td><?= $infoeleve['devoir1_maths']; ?></td>
                    <td><?= $infoeleve['devoir2_maths']; ?></td>
                    <td><?= $infoeleve['moyenne_maths']; ?></td>
                </tr>
            </tbody>
        </table>
        <?php
                }
            }
        ?>
    </div>

</body>
</html>
