<?php
require '../config/db.php';
require '../header.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM projets WHERE id=?");
$stmt->execute([$id]);
$projet = $stmt->fetch();

$stmt = $pdo->prepare("SELECT d.nom, a.role, a.date_affectation
FROM affections a
JOIN developpeurs d ON a.developpeur_id = d.id
WHERE a.projet_id=?
");
$stmt->execute([$id]);
$devs = $stmt->fetchAll();
?>

<h2><?= $projet['titre'] ?></h2>
<p><?= $projet['description'] ?></p>
<p>Statut : <?= $projet['statut'] ?></p>

<h3>Développeurs</h3>
<ul>
<?php foreach ($devs as $d): ?>
<li><?= $d['nom'] ?> - <?= $d['role'] ?> - <?= $d['date_affectation'] ?></li>
<?php endforeach; ?>
</ul>

<a href="listProjets.php">Retour</a>
