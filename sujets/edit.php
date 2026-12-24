<?php 
require __DIR__ ."/../config/database.php";
$erreurs = [];
$id = $_GET['id'];
if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $titre = $_POST['titre'];
    $categorie =  $_POST["categorie"];
    $difficulte =  $_POST["difficulte"];
    $description =  $_POST["description"];
    $formateur_id = (int) $_POST["formateur_id"];
    if($titre === ''){
        $erreurs[] = 'Le titre est obligatoire.';
    }
    if($categorie ===''){
        $erreurs[] = 'La categorie est obligatoire.';
    }
    if($description === ''){
        $erreurs[] = 'la difficulte est obligatoire.';
    }
    if($formateur_id === 0) {
         $erreurs[] = 'les formateurs sont obligatoires.';
    }
    if(count($erreurs) === 0){
        $pdo->query("UPDATE sujets SET titre ='$titre', categorie ='$categorie', difficulte = '$difficulte', description ='$description', formateur_id='$formateur_id' WHERE id = $id");
        header("location: index.php");
        exit;
    } 
} 

$sujet=$pdo->query("SELECT * FROM sujets WHERE id = $id")->fetch();
$formateur=$pdo->query("SELECT id,nom,prenom FROM formateurs ORDER BY id")->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>La difficulté doit être 1, 2 ou 3.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="1">

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="front">Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd">Base de données</option>
                    <option value="outils" selected>Outils</option>
                    <option value="soft_skills">Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" selected>1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="1" selected>Karim Alaoui</option>
                <option value="2">Nadia Chraibi</option>
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description">Image, conteneur, docker run, docker ps, docker exec.</textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
