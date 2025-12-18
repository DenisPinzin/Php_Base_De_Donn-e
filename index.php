<?php
// $nom = $_POST['nom'];
// $prenom = $_POST['prenom'];
if(isset($_POST['pseudo']) && isset($_POST['couleur'])){
    $pseudo = $_POST['pseudo'];
    $couleur = $_POST['couleur'];
}
//Exo4
$de = $_POST['de'] ?? null;
$error = $_GET['error'] ?? null;

if ($de !== null) {
    if ($de % 6 != 0 || $de == 0) {
        header("Location: index.php?error");
        exit;
    }
}
//exo5
if ($_POST) {
    if ($_POST['user'] == "admin" && $_POST['pass'] == "1234") {
        header("Location: valide.php");
        exit;
    } else {
        header("Location: index.php?invalid");
        exit;
    }
}
?>

<!-- <!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    body {
        background-color:<?php echo $couleur; ?> ;
    }
</style>
<body>
<!-- <?php 
// var_dump($_GET)
// echo $_GET['toto'].'<br>';
// echo $_GET['tutu'].'<br>';
// ?> 
    <form action="index.php" method="post">
        <label for="nom">Votre nom:</label>
        <input type="text" name="nom">
        <label for="prenom">Votre prenom:</label>
        <input type="text" name="prenom">
        <input type="submit" value="valider">    
    </form>

    <?php
    // echo '<p>Bonjour ' . $_POST['prenom'] . ' ' . $_POST['nom'] . '</p>';
    ?>
 <!-- <p>Bonjour <?php echo $prenom . ' ' . $nom ?></p> -->
  -->
<!-- </body> -->
<!-- </html> -->



<h1>EXERCICE</h1>

<h2>Exercice1</h2>
<?php
    if(isset($_GET['ville']) && isset($_GET['transport'])){
            echo '<p> La ville choisie est ' . $_GET['ville'] . ' ' . $_GET['transport'] . '</p>';
    }
?>
<!-- http://localhost/formulaireExo/index.php?ville=Pekin&transport=bus -->

<h2>Exercice2</h2>
    <form action="index.php" method="get">
        <label for="animal">Votre nom:</label>
        <input type="text" name="animal">
        <input type="submit" value="valider">    
    </form>
    <p>Votre animal choisi est : <?php if(isset($_POST['animal'])){ echo $_GET['animal'];} ?> </p>

<h2>Exercice3</h2>
    <h1><?php if(isset($_GET['pseudo'])){ echo  $pseudo;}?></h1>
    <form action="index.php" method="post">
        <select name="couleur">
            <option value="red">Rouge</option>
            <option value="green">Vert</option>
            <option value="blue">Bleu</option>
        </select>
        <input type="text" name="pseudo" placeholder="Pseudo">
        <input type="submit" value="valider">    
    </form>

<h2>Exercice 4</h2>

<form action="index.php" method="post">
    <label>Entrez un numéro</label>
    <input type="number" name="de">
    <input type="submit" value="valider">
</form>

<?php
if ($error !== null) {
    echo "<p>ERREUR : ce nombre n'est pas valide</p>";
}

if ($de !== null && $de % 6 == 0 && $de != 0) {
    echo "<p>C'est un multiple de 6</p>";
}
?>

<h2>Exercice 5</h2>
<form method="post" action="index.php">
    <input type="text" name="user" placeholder="Utilisateur">
    <input type="password" name="pass" placeholder="Mot de passe">
    <input type="submit" value="Connexion">
</form>

<?php
if (isset($_GET['invalid'])) {
    echo "<p>ERREUR</p>";
}
?>

