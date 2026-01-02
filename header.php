<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Projets</title>
    <link rel="stylesheet" href="/gestion_projets/style.css">
</head>
<body>

<header>
    <h2>Gestion des Projets</h2>

    <nav>
        <a href="/gestion_projets/index.php">Accueil</a> |
        <a href="/gestion_projets/developpeurs/listDeveloppeurs.php">Développeurs</a> |
        <a href="/gestion_projets/projects/listProjets.php">Projets</a> |
        <a href="/gestion_projets/technologies/listTechnologies.php">Technologies</a> |
        <a href="/gestion_projets/affectations/listAffectations.php">Affectations</a> |
        <a href="/gestion_projets/logout.php">Déconnexion</a>
    </nav>
    <hr>
</header>
