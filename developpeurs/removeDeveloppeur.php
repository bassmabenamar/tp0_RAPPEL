<?php
require '../config/db.php';
require '../header.php';
$id = $_GET['id'];

if (isset($_POST['confirm'])) {
    $stmt = $pdo->prepare("DELETE FROM developpeurs WHERE id=?");
    $stmt->execute([$id]);
    header("Location: listDeveloppeurs.php");
}
?>

<form method="post">
    <p>Confirmer la suppression ?</p>
    <button name="confirm">Oui</button>
    <a href="detailsDeveloppeur.php?id=<?= $id ?>">Non</a>
</form>
