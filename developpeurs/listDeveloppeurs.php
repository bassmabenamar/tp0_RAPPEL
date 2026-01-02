<?php
require '../config/db.php';
require '../header.php';
$nom = $_GET['nom'] ?? '';

$sql = "SELECT d.*, COUNT(a.id) AS nb_projets
FROM developpeurs d
LEFT JOIN affections a ON d.id = a.developpeur_id
WHERE d.nom LIKE ?
GROUP BY d.id
";

$stmt = $pdo->prepare($sql);
$stmt->execute(["%$nom%"]);
$devs = $stmt->fetchAll();
?>

<form>
    <input name="nom" placeholder="Filtrer par nom">
    <button>Filtrer</button>
</form>

<table border="1">
<tr>
    <th>Nom</th><th>Spécialité</th><th>Projets</th><th>Actions</th>
</tr>
<?php foreach ($devs as $d): ?>
<tr>
    <td><?= $d['nom'] ?></td>
    <td><?= $d['specialite'] ?></td>
    <td><?= $d['nb_projets'] ?></td>
    <td>
        <a href="detailsDeveloppeur.php?id=<?= $d['id'] ?>">Détails</a>
        <a href="editDeveloppeur.php?id=<?= $d['id'] ?>">Modifier</a>
        <a href="removeDeveloppeur.php?id=<?= $d['id'] ?>">Supprimer</a>
    </td>

</tr>

<?php endforeach; ?>
</table>
<a href="addDeveloppeur.php">ajouter developpeur</a>
