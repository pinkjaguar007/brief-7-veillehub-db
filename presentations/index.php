<?php
require __DIR__ . "/../config/database.php";

$presentations = $pdo->query(
    'SELECT presentations.id, presentations.date_presentation, presentations.note, presentations.feedback, apprenants.prenom AS apprenant_prenom, apprenants.nom AS apprenant_nom, sujets.titre AS sujet_titre FROM presentations
    JOIN apprenants ON apprenants.id = presentations.apprenant_id
    JOIN sujets ON sujets.id = presentations.sujet_id ORDER BY
    presentations.date_presentation DESC'
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>

<!-- Message de succès -->
<div class="alert alert-success">La présentation a bien été enregistrée.</div>

<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($presentations) === 0): ?>
                <tr><td colspan="6" class="empty">Aucune présentation pour le moment.</td></tr>
            <?php endif; ?>
            <?php foreach($presentations as $presentation): ?>
                <tr>
                    <td><?= htmlspecialchars(date('d/m/Y', strtotime($presentation['date_presentation']))) ?></td>
                    <td><?= htmlspecialchars($presentation['apprenant_prenom']) ?> <?= htmlspecialchars($presentation['apprenant_nom']) ?></td>
                    <td><?= htmlspecialchars($presentation['sujet_titre']) ?></td>
                    <?php if ($presentation['note'] === null): ?>
                        <td><span class="badge badge-amber">Pas encore notée</span></td>
                    <?php elseif ($presentation['note'] >= 15): ?>
                        <td><span class="badge badge-green"><?= htmlspecialchars((float) $presentation['note']) ?> / 20</span></td>
                    <?php elseif ($presentation['note'] >= 10): ?>
                        <td><span class="badge badge-amber"><?= htmlspecialchars((float) $presentation['note']) ?> / 20</span></td>
                    <?php else: ?>
                        <td><span class="badge badge-red"><?= htmlspecialchars((float) $presentation['note']) ?> / 20</span></td>
                    <?php endif; ?>
                    <?php if ($presentation['feedback'] === null || $presentation['feedback'] === ''): ?>
                        <td class="empty">—</td>
                    <?php else: ?>
                        <td><?= htmlspecialchars($presentation['feedback']) ?></td>
                    <?php endif; ?>
                    <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?= htmlspecialchars($presentation['id']) ?>">Noter</a>
                    <form method="post" action="delete.php">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($presentation['id']) ?>">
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
