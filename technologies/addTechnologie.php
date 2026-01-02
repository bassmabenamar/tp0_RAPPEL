<?php
require '../config/db.php';
require '../header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("
    INSERT INTO technologies(nom, description)
    VALUES(?,?)
    ")->execute([
        $_POST['nom'],
        $_POST['description']
    ]);
    header("Location: listTechnologies.php");
}
?>

<form method="post">
<input name="nom" placeholder="Nom technologie" required><br>
<textarea name="description"></textarea><br>
<button>Enregistrer</button>
</form>
