<?php
require '../config/db.php';
require '../header.php';

$id = $_GET['id'];

if (isset($_POST['confirm'])) {
    $pdo->prepare("DELETE FROM technologies WHERE id=?")->execute([$id]);
    header("Location: listTechnologies.php");
}
?>

<form method="post">
<p>Confirmer la suppression ?</p>
<button name="confirm">Oui</button>
<a href="details_technologie.php?id=<?= $id ?>">Non</a>
</form>
