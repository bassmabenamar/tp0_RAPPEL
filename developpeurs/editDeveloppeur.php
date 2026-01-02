<?php
require '../config/db.php';
require '../header.php';
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM developpeurs WHERE id=?");
$stmt->execute([$id]);
$dev = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE developpeurs
    SET nom=?, email=?, specialite=?
    WHERE id=?
    ");
    $stmt->execute([
        $_POST['nom'],
        $_POST['email'],
        $_POST['specialite'],
        $id
    ]);
    header("Location: detailsDeveloppeur.php?id=$id");
}
?>

<form method="post">
    <input name="nom" value="<?= $dev['nom'] ?>"><br>
    <input name="email" value="<?= $dev['email'] ?>"><br>
    <input name="specialite" value="<?= $dev['specialite'] ?>"><br>
    <button>modifier</button>
</form>
