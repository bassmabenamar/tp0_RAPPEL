<?php
require '../config/db.php';
require '../header.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM developpeurs WHERE id=?");
$stmt->execute([$id]);
$dev = $stmt->fetch();

$stmt = $pdo->prepare("SELECT p.titre, p.statut, a.role, a.date_affectation
FROM affections a
JOIN projets p ON a.projet_id = p.id
WHERE a.developpeur_id=?
");
$stmt->execute([$id]);
$projets = $stmt->fetchAll();
?>

<h2><?= $dev['nom'] ?></h2>
<img src="../uploads/<?= $dev['image'] ?>" width="150">
<p>Spécialité : <?= $dev['specialite'] ?></p>
<p>Email : <?= $dev['email'] ?></p>

<h3>Projets affectés</h3>
<ul>
<?php foreach ($projets as $p): ?>
<li>
<?= $p['titre'] ?> |
<?= $p['statut'] ?> |
<?= $p['role'] ?> |
<?= $p['date_affectation'] ?>
</li>
<?php endforeach; ?>
</ul>

<a href="listDeveloppeurs.php">Retour</a>
<a href="editDeveloppeur.php?id=<?= $id ?>">Modifier</a>
<a href="removeDeveloppeur.php?id=<?= $id ?>">supprimer</a>
