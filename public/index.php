<?php
require __DIR__ . '/../app/db.php';

// Gérer les actions (cocher / supprimer) avant d'afficher
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Cocher / décocher une tâche
    if (isset($_POST['basculer'])) {
        $id = (int) $_POST['id'];
        $stmt = $pdo->prepare("UPDATE taches SET termine = NOT termine WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    // Supprimer une tâche
    if (isset($_POST['supprimer'])) {
        $id = (int) $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM taches WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    header('Location: index.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM taches ORDER BY created_at DESC");
$taches = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JG Agency — Gestion de tâches</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Gestion de tâches</h1>
        <a href="ajouter.php" class="btn-ajouter">+ Ajouter une tâche</a>

        <?php if (count($taches) === 0): ?>
            <p class="vide">Aucune tâche pour le moment.</p>
        <?php else: ?>
            <ul class="liste-taches">
                <?php foreach ($taches as $tache): ?>
                    <li class="<?= $tache['termine'] ? 'terminee' : '' ?>">
                        <form method="post" class="form-bascule">
                            <input type="hidden" name="id" value="<?= $tache['id'] ?>">
                            <button type="submit" name="basculer" class="checkbox" title="Marquer comme terminée">
                                <?= $tache['termine'] ? '&#10003;' : '' ?>
                            </button>
                        </form>

                        <span class="titre"><?= htmlspecialchars($tache['titre']) ?></span>

                        <div class="actions">
                            <a href="modifier.php?id=<?= $tache['id'] ?>" class="btn-action">Éditer</a>
                            <form method="post" class="form-supprimer" onsubmit="return confirm('Supprimer cette tâche ?');">
                                <input type="hidden" name="id" value="<?= $tache['id'] ?>">
                                <button type="submit" name="supprimer" class="btn-action btn-supprimer">Supprimer</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>