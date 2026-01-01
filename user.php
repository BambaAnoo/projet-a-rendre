<?php 
include "actiontache.php"; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Tâches</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js"></script></head>
<body class="bg-light">
    <h2 class="text-center my-4">Gestion des Tâches</h2>
    <div class="container my-5">
        <div class="row justify-content-center mb-5">
            <div class="col-md-6">
                <form action="actiontache.php" method="POST" class="border bg-white shadow-sm rounded overflow-hidden">
                    <input type="hidden" name="id" value="<?= $id_form ?>">

                    <div class="<?= $mode_edition ? 'bg-info' : 'bg-primary' ?> text-white p-3">
                        <h2 class="h5 m-0"><?= $mode_edition ? ' Modifier la Tâche' : 'Ajouter une Tâche' ?></h2>
                    </div>

                    <div class="p-4">
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger py-1 small"><?= htmlspecialchars($_GET['error']) ?></div>
                        <?php endif; ?>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Titre</label>
                            <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($titre_form) ?>" placeholder="Nom de la tâche">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Description</label>
                            <textarea name="description" class="form-control" rows="2" placeholder="Détails..."><?= htmlspecialchars($desc_form) ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Statut</label>
                            <select name="statut" class="form-select">
                                <option value="En Cours" <?= $statut_form == 'En Cours' ? 'selected' : '' ?>>En Cours</option>
                                <option value="Terminé" <?= $statut_form == 'Terminé' ? 'selected' : '' ?>>Terminé</option>
                            </select>
                        </div>

                        <?php if($mode_edition): ?>
                            <button type="submit" name="modifier" class="btn btn-warning w-100 fw-bold">Enregistrer les modifications</button>
                            <a href="index.php" class="btn btn-light btn-sm w-100 mt-2">Annuler</a>
                        <?php else: ?>
                            <button type="submit" name="ajout" class="btn btn-success w-100 fw-bold">Ajouter</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        <hr>
        <h2 class=" my-4">Listes des Tâches  </h2>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            <?php foreach($affiche as $var): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body p-3">
                            <div class="mb-2">
                                <h6 class="fw-bold mb-0"><?= htmlspecialchars($var['titre']) ?></h6>
                            </div>
                            <p class="text-muted small mb-2 text-truncate"><?= htmlspecialchars($var['description']) ?></p>
                            
                            <div class="mb-3">
                                <span class="badge <?= $var['statut'] == 'Terminé' ? 'bg-success' : 'bg-warning text-dark' ?> small">
                                    <?= $var['statut'] ?>
                                </span>
                            </div>
                            <div class="d-flex gap-2 pt-2 border-top">
                                <a href="user.php?editer=<?= $var['id'] ?>" class="btn btn-outline-primary btn-sm flex-fill">Modifier</a>
                                <a href="actiontache.php?supprimer=<?= $var['id'] ?>" class="btn btn-outline-danger btn-sm flex-fill" onclick="return confirm('Supprimer ?')">Supprimer</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>