<?php
require 'includes/db.php';

// LIBERER une matière
if(isset($_GET['liberer'])){
    $id_m = (int)$_GET['liberer'];
    $stmt = $pdo->prepare("UPDATE matiere SET id_formateur = NULL WHERE id=?");
    $stmt->execute([$id_m]);
    header("Location: gestion_matieres.php");
    exit;
}

// ATTRIBUER un formateur
if(isset($_POST['attribuer'])){
    $id_matiere = (int)$_POST['id_matiere'];
    $id_formateur = (int)$_POST['id_formateur'];
    $stmt = $pdo->prepare("UPDATE matiere SET id_formateur = ? WHERE id=?");
    $stmt->execute([$id_formateur, $id_matiere]);
    header("Location: gestion_matieres.php");
    exit;
}

// Récupérer toutes les matières
$matieres = $pdo->query("SELECT m.id, m.nom_matiere, f.nom AS formateur
                         FROM matiere m
                         LEFT JOIN formateur f ON m.id_formateur = f.id
                         ORDER BY m.nom_matiere")->fetchAll(PDO::FETCH_ASSOC);

// Récupérer tous les formateurs
$formateurs = $pdo->query("SELECT id, nom FROM formateur ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Gestion des Matières</title>
<style>
body{
    font-family: Arial, sans-serif;
}
table{
    border-collapse: collapse;
    width: 90%;
    margin: 40px auto;
}
th, td{
    border:1px solid #ccc;
    padding:10px;
    text-align:left;
}
th{
    background:#eee;
}
a.btn, a.home-btn, button{
    padding:6px 12px;
    color:white;
    text-decoration:none;
    border-radius:4px;
    margin-right:5px;
    cursor:pointer;
    border:none;
}
a.btn{ background:#d9534f; }
a.home-btn{ background:#5bc0de; }
button{ background:#5cb85c; }
a.btn:hover, a.home-btn:hover, button:hover{
    opacity:0.8;
}
h2{
    text-align:center;
}
form{
    display:inline;
}
</style>
</head>
<body>

<h2>Gestion des matières</h2>

<div style="text-align:center; margin-bottom:20px;">
    <a class="home-btn" href="index.php">🏠 Retour à l'accueil</a>
</div>

<table>
<tr>
    <th>Matières</th>
    <th>Formateurs associés</th>
    <th>Actions</th>
</tr>
<?php foreach($matieres as $m): ?>
<tr>
    <td><?= htmlspecialchars($m['nom_matiere']); ?></td>
    <td><?= $m['formateur'] ? htmlspecialchars($m['formateur']) : "<i>Aucun</i>" ?></td>
    <td>
        <?php if($m['formateur']): ?>
            <a class="btn" href="gestion_matieres.php?liberer=<?= $m['id']; ?>" onclick="return confirm('Voulez-vous vraiment libérer ce formateur ?');">Libérer</a>
        <?php endif; ?>

        <?php if(!$m['formateur']): ?>
            <form method="post">
                <input type="hidden" name="id_matiere" value="<?= $m['id']; ?>">
                <select name="id_formateur" required>
                    <option value="">-- Choisir un formateur --</option>
                    <?php foreach($formateurs as $f): ?>
                        <option value="<?= $f['id']; ?>"><?= htmlspecialchars($f['nom']); ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" name="attribuer">Attribuer</button>
            </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>
