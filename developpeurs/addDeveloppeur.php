<?php
require '../config/db.php';
require '../header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $specialite = $_POST['specialite'];

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../images/$image");

    $stmt = $pdo->prepare("
    INSERT INTO developpeurs(nom,email,mot_de_passe,specialite,image)
    VALUES (?,?,?,?,?) ");
    $stmt->execute([$nom,$email,$password,$specialite,$image]);

    header("Location: listDeveloppeurs.php");
}
?>

<form method="post">
    <input name="nom" placeholder="Nom" ><br>
    <input name="email" type="email" placeholder="email"><br>
    <input name="password" placeholder="password" type="password" required><br>
    <input name="specialite" placeholder="Specialité"><br>
    <input type="file" name="image"><br>
    <button>enregistrer</button>
</form>
