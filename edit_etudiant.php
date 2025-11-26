<?php
include('includes/db.php');

$id = $_GET['id'] ?? null;



if (!$id) {
    die("Étudiant non trouvé !");
}

// Récupérer les infos de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM etudiant WHERE id = ?");
$stmt->execute([$id]);
$etudiant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$etudiant) {
    die("Aucun étudiant trouvé avec cet ID.");
}

// Récupérer les métiers
$metiers = $pdo->query("SELECT * FROM metier")->fetchAll(PDO::FETCH_ASSOC);

// Si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $id_metier = $_POST['id_metier'];

    $update = $pdo->prepare("UPDATE etudiant SET matricule=?, nom=?, prenom=?, date_naissance=?, sexe=?, id_metier=? WHERE id=?");
    $update->execute([$matricule, $nom, $prenom, $date_naissance, $sexe, $id_metier, $id]);

    header("Location: etudiant.php?message=modifié");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un étudiant</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php include('includes/header.php'); ?>

<div class="container">
    <h2>Modifier un étudiant</h2>

    <form method="POST">
        <label>Matricule :</label>
        <input type="text" name="matricule" value="<?= htmlspecialchars($etudiant['matricule']) ?>" required>

        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>

        <label>Prénom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>

        <label>Date de naissance :</label>
        <input type="date" name="date_naissance" value="<?= $etudiant['date_naissance'] ?>">

        <label>Sexe :</label>
        <select name="sexe">
            <option value="H" <?= $etudiant['sexe'] === 'H' ? 'selected' : '' ?>>Homme</option>
            <option value="F" <?= $etudiant['sexe'] === 'F' ? 'selected' : '' ?>>Femme</option>
        </select>

        <label>Métier :</label>
        <select name="id_metier">
            <?php foreach ($metiers as $m): ?>
                <option value="<?= $m['id'] ?>" <?= $etudiant['id_metier'] == $m['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($m['nom_metier']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">💾 Enregistrer les modifications</button>
        <a href="etudiant.php" class="btn-secondary">⬅ Retour</a>
    </form>
</div>

<?php include('includes/footer.php'); ?>
</body>
</html>
