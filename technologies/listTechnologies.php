<?php
require '../config/db.php';
require '../header.php';

$stmt = $pdo->query("
SELECT t.*, COUNT(pt.projet_id) AS nb_projets
FROM technologies t
LEFT JOIN projet_technologie pt ON t.id = pt.technologie_id
GROUP BY t.id
");
$technos = $stmt->fetchAll();
?>

<table border="1">
<tr>
<th>Nom</th><th>Projets</th><th>Actions</th>
</tr>

<?php foreach ($technos as $t): ?>
<tr>
<td><?= $t['nom'] ?></td>
<td><?= $t['nb_projets'] ?></td>
<td>
<a href="detailsTechnologie.php?id=<?= $t['id'] ?>">Détails</a>
<a href="editTechnologie.php?id=<?= $t['id'] ?>">Modifier</a>
<a href="removeTechnologie.php?id=<?= $t['id'] ?>">Supprimer</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<a href="addTechnologie.php">Ajouter technologie</a>
