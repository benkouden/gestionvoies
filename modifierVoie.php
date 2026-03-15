<?php

$id_voie = $_GET['id_voie'];
require('connexion.php');

$sql = "SELECT * FROM voie WHERE id_voie = $id_voie";
$result = mysqli_query($conn, $sql);
$voie = mysqli_fetch_assoc($result);


$villes = mysqli_query($conn, "SELECT * FROM ville ORDER BY nomville");


if (!$voie) {
    echo '<div class="alert alert-danger">Voie introuvable.</div>';
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion voie : Modification</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">

</head>

<body>
    <div class="container" style="margin-top: 80px;">
        <div class="fixed-top mb-3">
            <?php include('menu.php'); ?>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                Une erreur est survenue lors de la modification !
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <h2 class="mb-4">Modifier une Voie</h2>

        <div class="card mb-4">
            <div class="card-body">
                <form action="tr_modifierVoie.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_voie" value="<?= $voie['id_voie'] ?>">
                    <input type="hidden" name="ancienne_photo" value="<?= htmlspecialchars($voie['photo'] ?? '') ?>">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom de la voie</label>
                            <input type="text" value="<?= htmlspecialchars($voie['nom_voie']) ?>" name="nom_voie" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Ville</label>
                            <select name="id_ville" class="form-select" required>
                                <option value="">-- Choisir une ville --</option>
                                <?php

                                while ($ville = mysqli_fetch_assoc($villes)):
                                ?>
                                    <option value="<?= $ville['idville'] ?>" <?= ($voie['id_ville'] == $ville['idville']) ? 'selected' : '' ?>><?= htmlspecialchars($ville['nomville']) ?></option>
                                <?php endwhile; ?>
                            </select>

                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kilomètres</label>
                            <input type="number" step="0.1" value="<?= htmlspecialchars($voie['kilometres']) ?>" name="kilometres" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">État</label>
                            <select name="etat" class="form-select" required>
                                <option value="">-- Choisir un état --</option>
                                <option value="En cours" <?= ($voie['etat'] == 'En cours') ? 'selected' : '' ?>>En cours</option>
                                <option value="Terminée" <?= ($voie['etat'] == 'Terminée') ? 'selected' : '' ?>>Terminée</option>
                                <option value="En réparation" <?= ($voie['etat'] == 'En réparation') ? 'selected' : '' ?>>En réparation</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de construction</label>
                            <input type="date" value="<?= htmlspecialchars($voie['date_construction']) ?>" name="date_construction" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Coût de construction (FCFA)</label>
                            <input type="number" value="<?= htmlspecialchars($voie['cout_construction']) ?>" name="cout_construction" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Photo actuelle</label><br>
                            <?php if ($voie['photo']): ?>
                                <img src="uploads/<?= htmlspecialchars($voie['photo']) ?>" width="80" height="60"
                                    style="object-fit:cover;" class="mb-2"><br>
                            <?php else: ?>
                                <span class="text-muted">Aucune photo</span><br>
                            <?php endif; ?>

                            <label class="form-label mt-1">Nouvelle photo (optionnel)</label>
                            <input type="file" name="photo" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <button type="submit" name="submit" class="btn btn-success">Modifier la voie</button>
                    <a href="index.php" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>


    </div>

</body>

</html>