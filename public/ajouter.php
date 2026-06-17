<?php
require __DIR__ . '/../app/db.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');

    if ($titre === '') {
        $erreur = 'Le titre est obligatoire.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO taches (titre) VALUES (:titre)");
        $stmt->execute(['titre' => $titre]);

        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une tâche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Ajouter une tâche</h1>

    <?php if ($erreur): ?>
        <p style="color: red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="post" action="ajouter.php">
        <label for="titre">Titre de la tâche</label>
        <input type="text" id="titre" name="titre" required>
        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="index.php">&larr; Retour à la liste</a></p>
</body>
</html>