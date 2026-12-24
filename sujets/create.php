<?php 
require __DIR__ ."/../config/database.php";

$erreurs = [];
$titre = '';
$categorie = '';
$difficulte = '';
$formateur_id = '';
$description = '';
$categories = ['front' => 'Front-End', 'back' => 'Back-End', 'bdd' => 'Base de données', 'outils' => 'Outils', 'soft_skills' => 'Soft skills'];

// $requeteInsert = $pdo->prepare('INSERT INTO sujets (titre, categorie, difficulte,description, formateur_id)
//         VALUES (?,?,?,?,?)');

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $titre = trim($_POST['titre']);
    $categorie = $_POST['categorie'];
    $difficulte = $_POST['difficulte'];
    $description=$_POST['description'];
    $formateur_id = (int) $_POST['formateur_id'];

    if($titre === ''){
        $erreurs[] = 'Le titre est obligatoire.';
    }
    if(!in_array($categorie, ['front','back','bdd','outils','soft_skills'])){
        $erreurs[] = 'Merci de choisir une catégorie.';
    }
    if(!in_array($difficulte, [1,2,3])){
        $erreurs[] = 'Merci de choisir une difficulté.';
    }
    if($formateur_id <= 0){
        $erreurs[] = 'Merci de choisir un formateur.';
    }

    if(count($erreurs) === 0){
        // $requeteInsert->execute([$titre,$categorie,$difficulte,$description,$formateur_id]);
        $pdo->exec("INSERT INTO sujets (titre, categorie, difficulte,description, formateur_id)
         VALUES ('$titre','$categorie','$difficulte','$description','$formateur_id')");
        header('Location: index.php?message=ajout');
        exit;
    }
}
// $requeteFormateurs = $pdo->prepare
$formateurs = $pdo->query('SELECT id, prenom, nom FROM formateurs ORDER BY nom')->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.html">Statistiques</a>
            <a href="../sujets/index.html">Sujets</a>
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>Le titre est obligatoire.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                    <option value="front">Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd">Base de données</option>
                    <option value="outils">Outils</option>
                    <option value="soft_skills">Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="">— Choisir —</option>
                    <option value="1">1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">— Choisir un formateur —</option>
                <option value="1">Karim Alaoui</option>
                <option value="2">Nadia Chraibi</option>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
