<?php
session_start();
$bdd = new PDO('mysql:host=localhost;dbname=notemaster;charset=utf8', 'root', '');

if (!isset($_SESSION['passe'])) {
    header('Location: connexion.php');
    exit(); // Assure que le script s'arrête ici après la redirection
}

// $id_eleve = '';
if (isset($_GET['id'])) {
    $id_eleve = $_GET['id']; // Récupération de l'id de l'élève depuis l'URL

    if (isset($_POST['attribuer'])) {
        // Initialiser un tableau pour les messages d'erreur
        $errors = [];

        // Vérifiez si les champs sont remplis
        $required_fields = [
            'intero1_francais', 'intero2_francais', 'devoir1_francais', 'devoir2_francais', 'moyenne_francais',
            'intero1_anglais', 'intero2_anglais', 'devoir1_anglais', 'devoir2_anglais', 'moyenne_anglais',
            'intero1_hist', 'intero2_hist', 'devoir1_hist', 'devoir2_hist', 'moyenne_hist',
            'intero1_maths', 'intero2_maths', 'devoir1_maths', 'devoir2_maths', 'moyenne_maths',
            'moyenne_generale', 'rang', 'decision'
        ];

        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || trim($_POST[$field]) === '') {
                $errors[] = $field;
            }
        }

        if (empty($errors)) {
            // Récupération des données du formulaire
            $intero1_francais = htmlspecialchars(trim($_POST['intero1_francais']));
            $intero2_francais = htmlspecialchars(trim($_POST['intero2_francais']));
            $devoir1_francais = htmlspecialchars(trim($_POST['devoir1_francais']));
            $devoir2_francais = htmlspecialchars(trim($_POST['devoir2_francais']));
            $moyenne_francais = htmlspecialchars(trim($_POST['moyenne_francais']));

            $intero1_anglais = htmlspecialchars(trim($_POST['intero1_anglais']));
            $intero2_anglais = htmlspecialchars(trim($_POST['intero2_anglais']));
            $devoir1_anglais = htmlspecialchars(trim($_POST['devoir1_anglais']));
            $devoir2_anglais = htmlspecialchars(trim($_POST['devoir2_anglais']));
            $moyenne_anglais = htmlspecialchars(trim($_POST['moyenne_anglais']));

            $intero1_hist = htmlspecialchars(trim($_POST['intero1_hist']));
            $intero2_hist = htmlspecialchars(trim($_POST['intero2_hist']));
            $devoir1_hist = htmlspecialchars(trim($_POST['devoir1_hist']));
            $devoir2_hist = htmlspecialchars(trim($_POST['devoir2_hist']));
            $moyenne_hist = htmlspecialchars(trim($_POST['moyenne_hist']));

            $intero1_maths = htmlspecialchars(trim($_POST['intero1_maths']));
            $intero2_maths = htmlspecialchars(trim($_POST['intero2_maths']));
            $devoir1_maths = htmlspecialchars(trim($_POST['devoir1_maths']));
            $devoir2_maths = htmlspecialchars(trim($_POST['devoir2_maths']));
            $moyenne_maths = htmlspecialchars(trim($_POST['moyenne_maths']));

            $moyenne_generale = htmlspecialchars(trim($_POST['moyenne_generale']));
            $rang = htmlspecialchars(trim($_POST['rang']));
            $decision = htmlspecialchars(trim($_POST['decision']));

            // Insérer les notes dans la table 'notes'
            $envoienote = $bdd->prepare('INSERT INTO notes(intero1_francais, intero2_francais, devoir1_francais, devoir2_francais, moyenne_francais,
            intero1_anglais, intero2_anglais, devoir1_anglais, devoir2_anglais, moyenne_anglais,
            intero1_hist, intero2_hist, devoir1_hist, devoir2_hist, moyenne_hist,
            intero1_maths, intero2_maths, devoir1_maths, devoir2_maths, moyenne_maths, moyenne_generale, rang, decision)
            VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');

            // Vérifier si l'insertion s'est bien déroulée
            $envoienote->execute(array($intero1_francais, $intero2_francais, $devoir1_francais, $devoir2_francais, $moyenne_francais,
            $intero1_anglais, $intero2_anglais, $devoir1_anglais, $devoir2_anglais, $moyenne_anglais,
            $intero1_hist, $intero2_hist, $devoir1_hist, $devoir2_hist, $moyenne_hist,
            $intero1_maths, $intero2_maths, $devoir1_maths, $devoir2_maths, $moyenne_maths, $moyenne_generale, $rang, $decision));

            if ($envoienote) {
                $msg = "Note ajouté avec succès";
                echo "<script>alert(\"$msg\")</script>";
                header('Location: dashbord.php');
            } else {
                $msg = "Ajout échoué";
                echo "<script>alert(\"$msg\")</script>";
            }
        } else {
            $msg = "Veuillez remplir tous les champs du formulaire: " . implode(', ', $errors);
            echo "<script>alert(\"$msg\")</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../admin/css/attribuer.css">
    <title>Attribuer des notes</title>
</head>
<body>
    
    <div class="grand">
        <h1>ATTRIBUTION DES NOTES</h1>
        <center><div class="barre"></div></center>
        <form action="" method="post">
            <!-- ID de l'élève -->
            
            <!-- Zone note 1 (FRANCAIS) -->
            <h5>FRANCAIS</h5>
            <div class="zone">
                <div>
                    <label for="intero1_francais">Interrogation 1 :</label><br>
                    <input type="text" name="intero1_francais" id="intero1_francais" class="champ_note" required>
                </div>
                <div>
                    <label for="intero2_francais">Interrogation 2 :</label><br>
                    <input type="text" name="intero2_francais" id="intero2_francais" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir1_francais">Devoir 1 :</label><br>
                    <input type="text" name="devoir1_francais" id="devoir1_francais" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir2_francais">Devoir 2 :</label><br>
                    <input type="text" name="devoir2_francais" id="devoir2_francais" class="champ_note" required>
                </div>
                <div>
                    <label for="moyenne_francais">Moyenne :</label><br>
                    <input type="text" name="moyenne_francais" id="moyenne_francais" class="champ_note" required>
                </div>
            </div>
            <!-- Zone note 2 -->
            <h5>ANGLAIS</h5>
            <div class="zone">
                <div>
                    <label for="intero1_anglais">Interrogation 1 :</label><br>
                    <input type="text" name="intero1_anglais" id="intero1_anglais" class="champ_note" required>
                </div>
                <div>
                    <label for="intero2_anglais">Interrogation 2 :</label><br>
                    <input type="text" name="intero2_anglais" id="intero2_anglais" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir1_anglais">Devoir 1 :</label><br>
                    <input type="text" name="devoir1_anglais" id="devoir1_anglais" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir2_anglais">Devoir 2 :</label><br>
                    <input type="text" name="devoir2_anglais" id="devoir2_anglais" class="champ_note" required>
                </div>
                <div>
                    <label for="moyenne_anglais">Moyenne :</label><br>
                    <input type="text" name="moyenne_anglais" id="moyenne_anglais" class="champ_note" required>
                </div>
            </div>
            <!-- Zone note 3 -->
            <h5>HISTOIRE</h5>
            <div class="zone">
                <div>
                    <label for="intero1_hist">Interrogation 1 :</label><br>
                    <input type="text" name="intero1_hist" id="intero1_hist" class="champ_note" required>
                </div>
                <div>
                    <label for="intero2_hist">Interrogation 2 :</label><br>
                    <input type="text" name="intero2_hist" id="intero2_hist" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir1_hist">Devoir 1 :</label><br>
                    <input type="text" name="devoir1_hist" id="devoir1_hist" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir2_hist">Devoir 2 :</label><br>
                    <input type="text" name="devoir2_hist" id="devoir2_hist" class="champ_note" required>
                </div>
                <div>
                    <label for="moyenne_hist">Moyenne :</label><br>
                    <input type="text" name="moyenne_hist" id="moyenne_hist" class="champ_note" required>
                </div>
            </div>
            <!-- Zone note 4 -->
            <h5>MATHEMATIQUES</h5>
            <div class="zone">
                <div>
                    <label for="intero1_maths">Interrogation 1 :</label><br>
                    <input type="text" name="intero1_maths" id="intero1_maths" class="champ_note" required>
                </div>
                <div>
                    <label for="intero2_maths">Interrogation 2 :</label><br>
                    <input type="text" name="intero2_maths" id="intero2_maths" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir1_maths">Devoir 1 :</label><br>
                    <input type="text" name="devoir1_maths" id="devoir1_maths" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir2_maths">Devoir 2 :</label><br>
                    <input type="text" name="devoir2_maths" id="devoir2_maths" class="champ_note" required>
                </div>
                <div>
                    <label for="moyenne_maths">Moyenne :</label><br>
                    <input type="text" name="moyenne_maths" id="moyenne_maths" class="champ_note" required>
                </div>
            </div>
            <!-- Zone note 5 -->
            <h5>MOYENNE GENERALE</h5>
            <div class="zone">
                <div>
                    <label for="moyenne_generale">Moyenne Générale :</label><br>
                    <input type="text" name="moyenne_generale" id="moyenne_generale" class="champ_note" required>
                </div>
                <div>
                    <label for="rang">Rang :</label><br>
                    <input type="text" name="rang" id="rang" class="champ_note" required>
                </div>
                <div>
                    <label for="decision">Décision :</label><br>
                    <input type="text" name="decision" id="decision" class="champ_note" required>
                </div>
            </div>
            <div class="bouton">
                <button type="submit" name="attribuer">Attribuer</button>
            </div>
        </form>
    </div>

</body>
</html>
