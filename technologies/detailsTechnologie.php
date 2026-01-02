<?php
require '../config/db.php';
require '../header.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM technologies WHERE id=?");
$stmt->execute([$id]);
$tech = $stmt->fetch();

$stmt = $pdo->prepare("SELECT p.titre, p.statut
FROM projets p
JOIN projet_technologie pt ON p.id = pt.projet_id
WHERE pt.technologie_id=?
");
$stmt->execute([$id]);
$projets = $stmt->fetchAll();
?>

<h2><?= $tech['nom'] ?></h2>
<p><?= $tech['description'] ?></p>

<h3>Projets utilisant cette technologie</h3>
<ul>
<?php foreach ($projets as $p): ?>
<li><?= $p['titre'] ?> - <?= $p['statut'] ?></li>
<?php endforeach; ?>
</ul>

<a href="listTechnologies.php">Retour</a>
<a href="editTechnologie.php?id=<?= $id ?>">Modifier</a>
<a href="removeTechnologie.php?id=<?= $id ?>">Supprimer</a>
