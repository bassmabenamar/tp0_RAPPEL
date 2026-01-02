<?php
require '../config/db.php';
require '../header.php';

$stmt = $pdo->query("SELECT p.*, COUNT(a.id) AS nb_devs
FROM projets p
LEFT JOIN affections a ON p.id = a.projet_id
GROUP BY p.id
");
$projets = $stmt->fetchAll();
?>

<table border="1">
<tr>
<th>Titre</th><th>Type</th><th>Statut</th><th>Date fin</th><th>Développeurs</th><th>Actions</th>
</tr>

<?php foreach ($projets as $p): ?>
<tr>
<td><?= $p['titre'] ?></td>
<td><?= $p['type_projet'] ?></td>
<td><?= $p['statut'] ?></td>
<td><?= $p['date_fin'] ?></td>
<td><?= $p['nb_devs'] ?></td>
<td>
<a href="detailsProjet.php?id=<?= $p['id'] ?>">Détails</a>
<a href="editProjet.php?id=<?= $p['id'] ?>">Modifier</a>
<a href="removeProjet.php?id=<?= $p['id'] ?>">Supprimer</a>
</td>
</tr>
<?php endforeach; ?>
</table>
