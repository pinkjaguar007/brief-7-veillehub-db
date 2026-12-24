<?php
require __DIR__ . "/../config/database.php";

$id = 0;

$sujets = $pdo->query(
    'SELECT sujets.id, sujets.titre, sujets.categorie, sujets.difficulte, formateurs.prenom, formateurs.nom FROM sujets
    JOIN formateurs ON formateurs.id = sujets.formateur_id ORDER BY
    sujets.titre'
)->fetchAll();

$categories = ['front' => 'Front-End', 'back' => 'Back-End', 'bdd' => 'Base de données', 'outils' => 'Outils', 'soft_skills' => 'Soft skills'];
$difficulte = [1 => 'Facile', 2 => 'Moyen', 3 => 'Difficile'];

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<div class="alert alert-success">Le sujet a bien été enregistré.</div>

<!-- Message d'erreur -->
<div class="alert alert-error">Ce sujet a déjà été présenté : il ne peut pas être supprimé.</div>

<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($sujets) === 0): ?>
                <tr><td colspan="4" class="empty">Aucun sujet pour le moment.</td></tr>
            <?php endif; ?>
            <?php foreach($sujets as $sujet): ?>
                <tr>
                    <td><?= htmlspecialchars($sujet['titre']) ?></td>
                    <td><span class="badge"><?= $categories[$sujet['categorie']] ?></span></td>
                    <?php if($difficulte[$sujet['difficulte']] === 'Facile'): ?> 
                        <td><span class="badge badge-green">
                            <?= $difficulte[$sujet['difficulte']]?></span></td>
                    <?php endif; ?>
                    <?php if($difficulte[$sujet['difficulte']] === 'Moyen'): ?> 
                        <td><span class="badge badge-amber">
                            <?= $difficulte[$sujet['difficulte']]?></span></td>
                    <?php endif; ?>
                    <?php if($difficulte[$sujet['difficulte']] === 'Difficile'): ?> 
                        <td><span class="badge badge-red">
                            <?= $difficulte[$sujet['difficulte']]?></span></td>
                    <?php endif; ?>
                    <td><?=htmlspecialchars($sujet['prenom'])?> <?=htmlspecialchars($sujet['nom']) ?></td>
                    <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?= htmlspecialchars($sujet['id']) ?>">Modifier</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($sujet['id']) ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
                </tr>
            <?php endforeach; ?>
         
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
