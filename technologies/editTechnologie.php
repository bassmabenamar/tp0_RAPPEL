<?php
require '../config/db.php';
require '../header.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM technologies WHERE id=?");
$stmt->execute([$id]);
$tech = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->prepare("
    UPDATE technologies SET nom=?, description=? WHERE id=?
    ")->execute([
        $_POST['nom'],
        $_POST['description'],
        $id
    ]);
    header("Location: detailsTechnologie.php?id=$id");
}
?>

<form method="post">
<input name="nom" value="<?= $tech['nom'] ?>"><br>
<textarea name="description"><?= $tech['description'] ?></textarea><br>
<button>Modifier</button>
</form>
