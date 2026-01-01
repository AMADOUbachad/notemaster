<?php
session_start();
$bdd = new PDO('mysql:host=localhost;dbname=notemaster;charset=utf8', 'root', '');

if (!isset($_SESSION['passe'])) {
    header('Location: connexion.php');
    exit(); // Assure que le script s'arrête ici après la redirection
}

if (isset($_GET['id'])) {
    $id = $_GET['id']; // Récupération de l'id de l'élève depuis l'URL

    $recupe = $bdd->prepare('SELECT * FROM notes WHERE id = ?');
    $recupe->execute([$id]);
    $donner = $recupe->fetch();
}

if (isset($_POST['modifier'])) {
    $rec = $bdd->prepare('UPDATE notes SET intero1_francais = ?, intero2_francais = ?, devoir1_francais = ?, devoir2_francais = ?, moyenne_francais = ?,
    intero1_anglais = ?, intero2_anglais = ?, devoir1_anglais = ?, devoir2_anglais = ?, moyenne_anglais = ?,
    intero1_hist = ?, intero2_hist = ?, devoir1_hist = ?, devoir2_hist = ?, moyenne_hist = ?,
    intero1_maths = ?, intero2_maths = ?, devoir1_maths = ?, devoir2_maths = ?, moyenne_maths = ?,
    moyenne_generale = ?, rang = ?, decision = ? WHERE id = ?');

    $rec->execute([
        $_POST['intero1_francais'],
        $_POST['intero2_francais'],
        $_POST['devoir1_francais'],
        $_POST['devoir2_francais'],
        $_POST['moyenne_francais'],

        $_POST['intero1_anglais'],
        $_POST['intero2_anglais'],
        $_POST['devoir1_anglais'],
        $_POST['devoir2_anglais'],
        $_POST['moyenne_anglais'],

        $_POST['intero1_hist'],
        $_POST['intero2_hist'],
        $_POST['devoir1_hist'],
        $_POST['devoir2_hist'],
        $_POST['moyenne_hist'],

        $_POST['intero1_maths'],
        $_POST['intero2_maths'],
        $_POST['devoir1_maths'],
        $_POST['devoir2_maths'],
        $_POST['moyenne_maths'],

        $_POST['moyenne_generale'],
        $_POST['rang'],
        $_POST['decision'],
        $_POST['id']
    ]);

    header('Location: dashbord.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../admin/css/attribuer.css">
    <title>Modification</title>
</head>
<body>
    
    <div class="grand">
        <h1>MODIFICATION DES NOTES</h1>
        <center><div class="barre"></div></center>
        <form action="" method="post">
            <!-- ID de l'élève -->
            
            
            <!-- Zone note 1 (FRANCAIS) -->
            <h5>FRANCAIS</h5>
            <div class="zone">
                <div>
                    <label for="intero1_francais">Interrogation 1 :</label><br>
                    <input type="text" value="<?php echo $donner['intero1_francais'] ?>" name="intero1_francais" id="intero1_francais" class="champ_note" required>
                </div>
                <div>
                    <label for="intero2_francais">Interrogation 2 :</label><br>
                    <input type="text" value="<?php echo $donner['intero2_francais'] ?>" name="intero2_francais" id="intero2_francais" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir1_francais">Devoir 1 :</label><br>
                    <input type="text" value="<?php echo $donner['devoir1_francais'] ?>" name="devoir1_francais" id="devoir1_francais" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir2_francais">Devoir 2 :</label><br>
                    <input type="text" value="<?php echo $donner['devoir2_francais'] ?>" name="devoir2_francais" id="devoir2_francais" class="champ_note" required>
                </div>
                <div>
                    <label for="moyenne_francais">Moyenne :</label><br>
                    <input type="text" value="<?php echo $donner['moyenne_francais'] ?>" name="moyenne_francais" id="moyenne_francais" class="champ_note" required>
                </div>
            </div>
            <!-- Zone note 2 -->
            <h5>ANGLAIS</h5>
            <div class="zone">
                <div>
                    <label for="intero1_anglais">Interrogation 1 :</label><br>
                    <input type="text" value="<?php echo $donner['intero1_anglais'] ?>" name="intero1_anglais" id="intero1_anglais" class="champ_note" required>
                </div>
                <div>
                    <label for="intero2_anglais">Interrogation 2 :</label><br>
                    <input type="text" value="<?php echo $donner['intero2_anglais'] ?>" name="intero2_anglais" id="intero2_anglais" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir1_anglais">Devoir 1 :</label><br>
                    <input type="text" value="<?php echo $donner['devoir1_anglais'] ?>" name="devoir1_anglais" id="devoir1_anglais" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir2_anglais">Devoir 2 :</label><br>
                    <input type="text" value="<?php echo $donner['devoir2_anglais'] ?>" name="devoir2_anglais" id="devoir2_anglais" class="champ_note" required>
                </div>
                <div>
                    <label for="moyenne_anglais">Moyenne :</label><br>
                    <input type="text" value="<?php echo $donner['moyenne_anglais'] ?>" name="moyenne_anglais" id="moyenne_anglais" class="champ_note" required>
                </div>
            </div>
            <!-- Zone note 3 -->
            <h5>HIST-GEO</h5>
            <div class="zone">
                <div>
                    <label for="intero1_hist">Interrogation 1 :</label><br>
                    <input type="text" value="<?php echo $donner['intero1_hist'] ?>" name="intero1_hist" id="intero1_hist" class="champ_note" required>
                </div>
                <div>
                    <label for="intero2_hist">Interrogation 2 :</label><br>
                    <input type="text" value="<?php echo $donner['intero2_hist'] ?>" name="intero2_hist" id="intero2_hist" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir1_hist">Devoir 1 :</label><br>
                    <input type="text" value="<?php echo $donner['devoir1_hist'] ?>" name="devoir1_hist" id="devoir1_hist" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir2_hist">Devoir 2 :</label><br>
                    <input type="text" value="<?php echo $donner['devoir2_hist'] ?>" name="devoir2_hist" id="devoir2_hist" class="champ_note" required>
                </div>
                <div>
                    <label for="moyenne_hist">Moyenne :</label><br>
                    <input type="text" value="<?php echo $donner['moyenne_hist'] ?>" name="moyenne_hist" id="moyenne_hist" class="champ_note" required>
                </div>
            </div>
            <!-- Zone note 4 -->
            <h5>MATHS</h5>
            <div class="zone">
                <div>
                    <label for="intero1_maths">Interrogation 1 :</label><br>
                    <input type="text" value="<?php echo $donner['intero1_maths'] ?>" name="intero1_maths" id="intero1_maths" class="champ_note" required>
                </div>
                <div>
                    <label for="intero2_maths">Interrogation 2 :</label><br>
                    <input type="text" value="<?php echo $donner['intero2_maths'] ?>" name="intero2_maths" id="intero2_maths" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir1_maths">Devoir 1 :</label><br>
                    <input type="text" value="<?php echo $donner['devoir1_maths'] ?>" name="devoir1_maths" id="devoir1_maths" class="champ_note" required>
                </div>
                <div>
                    <label for="devoir2_maths">Devoir 2 :</label><br>
                    <input type="text" value="<?php echo $donner['devoir2_maths'] ?>" name="devoir2_maths" id="devoir2_maths" class="champ_note" required>
                </div>
                <div>
                    <label for="moyenne_maths">Moyenne :</label><br>
                    <input type="text" value="<?php echo $donner['moyenne_maths'] ?>" name="moyenne_maths" id="moyenne_maths" class="champ_note" required>
                </div>
            </div>
            <br>
            <center><div class="barre"></div></center>
            <br>
            <div class="zone">
                <div>
                    <label for="moyenne_generale">Moyenne Générale :</label><br>
                    <input type="text" value="<?php echo $donner['moyenne_generale'] ?>" name="moyenne_generale" id="moyenne_generale" class="champ_note" required>
                </div>
                <div>
                    <label for="rang">Rang :</label><br>
                    <input type="text" value="<?php echo $donner['rang'] ?>" name="rang" id="rang" class="champ_note" required>
                </div>
                <div>
                    <label for="decision">Décision :</label><br>
                    <select name="decision" id="decision" class="select">
                        <option value="<?php echo $donner['decision'] ?>"><?php echo $donner['decision'] ?></option>
                    </select>
                </div>
            </div>
            <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
            <!-- Boutons pour soumettre ou réinitialiser le formulaire -->
            <div>
                <input type="submit" name="modifier" value="MODIFIER MAINTENANT" class="btn1">
            </div>
        </form>
    </div>

</body>
</html>
