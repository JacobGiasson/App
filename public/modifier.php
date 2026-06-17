<?php
require __DIR__ . '/../app/db.php';

$id = (int) ($_GET['id'] ?? 0);
$erreur = '';

// Enregistrer la modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $titre = trim($_POST['titre'] ?? '');

    if ($titre === '') {
        $erreur = 'Le titre est obligatoire.';
    } else {
        $stmt = $pdo->prepare("UPDATE taches SET titre = :titre WHERE id = :id");
        $stmt->execute(['titre' => $titre, 'id' => $id]);

        header('Location: index.php');
        exit;
    }
}

// Aller chercher la tâche à éditer
$stmt = $pdo->prepare("SELECT * FROM taches WHERE id = :id");
$stmt->execute(['id' => $id]);
$tache = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$tache) {
    die("Tâche introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une tâche</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Modifier une tâche</h1>

        <?php if ($erreur): ?>
            <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
        <?php endif; ?>

        <form method="post" action="modifier.php">
            <input type="hidden" name="id" value="<?= $tache['id'] ?>">
            <label for="titre">Titre de la tâche</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($tache['titre']) ?>" required>
            <button type="submit" class="btn-ajouter">Enregistrer</button>
        </form>

        <p><a href="index.php" class="retour">&larr; Retour à la liste</a></p>
    </div>
</body>
</html>