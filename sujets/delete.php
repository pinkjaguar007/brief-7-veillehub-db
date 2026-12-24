<?php 

require __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int) $_POST['id'];
    $pdo->exec("DELETE FROM sujets WHERE id = $id");
}
header('Location: index.php?message=suppression');
exit;
?>