<?php
session_start();
$bdd = new PDO('mysql:host=localhost;dbname=notemaster;charset=utf8', 'root', '');

if (!$_SESSION['passe']) {
    header('Location: connexion.php');
    exit(); // Assure que le script s'arrête ici après la redirection
}

if (isset($_POST['ajout_eleve'])) {
    if (!empty($_POST['matricule']) && !empty($_POST['nom']) && !empty($_POST['prenom']) &&
        !empty($_POST['naissance']) && !empty($_POST['nom_classe']) && !empty($_POST['email_parents']) && !empty($_POST['numero_parents'])) {

        $matricule = htmlspecialchars($_POST['matricule']);
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $naissance = htmlspecialchars($_POST['naissance']);
        $classe_id = htmlspecialchars($_POST['nom_classe']);
        $email_parents = htmlspecialchars($_POST['email_parents']);
        $numero_parents = htmlspecialchars($_POST['numero_parents']);

        // Vérifier la longueur du matricule
        if (strlen($matricule) > 8) {
            $msg = "Le numéro matricule ne doit pas dépasser 8 caractères.";
            echo "<script>alert(\"$msg\")</script>";
        } else {
            // Vérifier si le matricule existe déjà
            $checkMatricule = $bdd->prepare('SELECT COUNT(*) FROM eleves WHERE matricule = ?');
            $checkMatricule->execute(array($matricule));
            $matriculeExists = $checkMatricule->fetchColumn();

            if ($matriculeExists > 0) {
                $msg = "Le numéro matricule existe déjà.";
                echo "<script>alert(\"$msg\")</script>";
            } else {
                $envoie = $bdd->prepare('INSERT INTO eleves(matricule, nom, prenom, naissance, classe_id, email_parents, numero_parents)
                VALUES(?,?,?,?,?,?,?)');
                $envoie->execute(array($matricule, $nom, $prenom, $naissance, $classe_id, $email_parents, $numero_parents));

                if ($envoie) {
                    $msg = "Élève ajouté avec succès";
                    echo "<script>alert(\"$msg\")</script>";
                } else {
                    $msg = "Erreur lors de l'ajout de l'élève";
                    echo "<script>alert(\"$msg\")</script>";
                }
            }
        }
    } else {
        $msg = "Veuillez remplir tous les champs";
        echo "<script>alert(\"$msg\")</script>";
    }
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $supr = $bdd->prepare('DELETE FROM eleves WHERE id = ?');
    $supr->execute(array($id));

    if ($supr) {
        $msg = "L'élève a été supprimé avec succès !";
        echo "<script>alert(\"$msg\")</script>";
    } else {
        $msg = "Erreur lors de la suppression de l'élève";
        echo "<script>alert(\"$msg\")</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
    <link rel="stylesheet" href="../boxicons/css/boxicons.min.css">
    <link rel="stylesheet" href="../admin/css/dashbord.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo" onclick="showContent('home')">
            <a href="">NoteMaster</a>
        </div>
        <hr>
        <ul>
            <li><a href="#" onclick="showContent('ajout')"><i class='bx bx-user'></i> | AJOUTER DES ÉLÈVES</a></li>
            <li><a href="#" onclick="showContent('liste')"><i class='bx bx-list-ul'></i> | LISTE DES ÉLÈVES</a></li>
            <li><a href="#" onclick="showContent('attribuer')"><i class='bx bx-home'></i> | CLASSES DISPONIBLES</a></li>
            <br>
            <hr>
            <li><a href="deconnexionadmin.php"><i class='bx bx-log-out'></i> | SE DECONNECTER</a></li>
        </ul>
    </div>
    <div class="main-content">
        <header>
            <h1><i class='bx bx-bar-chart-alt'></i> TABLEAU DE BORD</h1>
            <div class="search-profile">
                <form class="search-form" action="#">
                    <input type="text" placeholder="Rechercher..." required>
                    <button type="submit"><i class='bx bx-search'></i></button>
                </form>
                <div class="profile-icon">
                    <i class='bx bx-user-circle'></i>
                </div>
            </div>
        </header>

        <!--------------- Accueil --------------->

        <div id="home" class="content active">
            <h2>Bienvenue sur votre espace administrateur</h2>
            <p>Vous pouvez maintenant effectuer vos tâches !</p>
            
        </div>

        <!--------------- Ajouter les élèves --------------->

        <div id="ajout" class="content">
            <h2>Ajouter les élèves</h2>
            <form action="" method="post" class="form">
                <div class="espace_ajout">
                    <div>
                        <label for=""><b>N° Matricule :</b></label><br>
                        <input type="text" name="matricule" class="champ_question" required>
                    </div>
                    <div>
                        <label for=""><b>Nom :</b></label><br>
                        <input type="text" name="nom" class="champ_question" required>
                    </div>
                    <div>
                        <label for=""><b>Prénom (s) :</b></label><br>
                        <input type="text" name="prenom" class="champ_question" required>
                    </div>
                    <div>
                        <label for=""><b>Date de naissance :</b></label><br>
                        <input type="date" name="naissance" class="champ_question" required>
                    </div>
                    <div>
                        <label for=""><b>Classe :</b></label><br>
                        <select name="nom_classe" id="nom_classe">
                        <?php
                        $recupclasse = $bdd->prepare('SELECT * FROM classes');
                        $recupclasse->execute(array());
                        while ($laclasse = $recupclasse->fetch()) {
                            echo '<option value="'.$laclasse['id'].'">'.$laclasse['nom_classe'].'</option>';
                        }
                        ?>
                        </select>
                    </div>
                    <div>
                        <label for=""><b>Email des parents :</b></label><br>
                        <input type="email" name="email_parents" class="champ_question" required>
                    </div>
                    <div>
                        <label for=""><b>Numéro du parent :</b></label><br>
                        <input type="number" name="numero_parents" class="champ_question" required>
                    </div>
                    <input type="submit" name="ajout_eleve" value="AJOUTER L'ELEVE" class="btn_ajout_eleves">
                </div>
            </form>
        </div>

        <!--------------- Liste des élèves --------------->

        <div id="liste" class="content">
            <h2>Liste des élèves</h2>
            <div class="espace_liste_eleves">
                <table>
                    <thead>
                        <tr>
                            <th>N°</th>
                            <th>MATRICULE</th>
                            <th>NOM</th>
                            <th>PRENOM</th>
                            <th>NAISSANCE</th>
                            <th>CLASSE</th>
                            <th>NOTES</th>
                            <th>MODIFIER</th>
                            <th>SUPPRIMER</th>
                            <th>DETAIL</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recupeleve = $bdd->prepare('SELECT eleves.*, classes.nom_classe FROM eleves
                        JOIN classes ON eleves.classe_id = classes.id');
                        $recupeleve->execute(array());

                        while ($eleve = $recupeleve->fetch()) {
                        ?>
                        <tr>
                            <td><b><?= $eleve['id']; ?></b></td>
                            <td><?= $eleve['matricule']; ?></td>
                            <td><?= $eleve['nom']; ?></td>
                            <td><?= $eleve['prenom']; ?></td>
                            <td><?= $eleve['naissance']; ?></td>
                            <td><?= $eleve['nom_classe']; ?></td>
                            <td><a href="attribuer.php?id=<?= $eleve['id']; ?> "><button class="attribuer">Attribuer</button></a></td>
                            <td><a href="modifier.php?id=<?= $eleve['id']; ?>"><button class="modifier">Modifier</button></a></td>
                            <td><a href="#" onclick="confirmDelete(<?= $eleve['id']; ?>)"><button class="supprimer">Supprimer</button></a></td>
                            <td><a href="plus.php?id=<?= $eleve['id']; ?>"><button class="plus">Plus</button></a></td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!--------------- Nos classes  --------------->

        <div id="attribuer" class="content">
            <h2>Nos classes disponibles</h2>
            <?php 
                $prendreclasse = $bdd->prepare('SELECT * FROM classes');
                $prendreclasse->execute(array());
                while ($nosclasses = $prendreclasse->fetch()) {
                    $_SESSION['nom_classe'] = $nosclasses['nom_classe'];
            ?>

            <p style="margin-left: 2em;"><?= $nosclasses['nom_classe']; ?></p>

            <?php
                }
            ?>
        </div>

        <!--------------- Suppression des élèves --------------->

        <!-- <div id="supprimer" class="content">
            <h2>Suppression des élèves</h2>
            <p>Contenu pour nous contacter.</p>
        </div> -->
    </div>
    <script src="../admin/js/dashbord.js"></script>
    <script>
        function confirmDelete(id) {
            if (confirm("Voulez-vous vraiment supprimer cet élève ?")) {
                window.location.href = "dashbord.php?id=" + id;
            }
        }
    </script>
</body>
</html>
