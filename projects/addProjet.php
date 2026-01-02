<?php
require '../config/db.php';
require '../header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO projets(titre,description,type_projet,date_debut,date_fin,statut)
    VALUES(?,?,?,?,?,?)
    ");
    $stmt->execute([
        $_POST['titre'],
        $_POST['description'],
        $_POST['type'],
        $_POST['date_debut'],
        $_POST['date_fin'],
        $_POST['statut'],
    ]);
    header("Location: listProjets.php");
}
?>

<form method="post">
<input name="titre" placeholder="Titre"><br>
<input name="type" placeholder="Type"><br>
<select name="statut">
    <option>en cours</option>
    <option>terminé</option>
    <option>annulé</option>
</select><br>
<input type="date" name="date_debut"><br>
<input type="date" name="date_fin"><br>
<textarea name="description"></textarea><br>
<button>Ajouter</button>
</form>
