<?php
require 'includes/db.php';
require 'includes/header.php';

// Ajout matière
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_matiere'])) {
    $nom = trim($_POST['nom_matiere']);
    $coef = (float)$_POST['coefficient'];
    $stmt = $pdo->prepare("INSERT INTO matiere (nom_matiere, coefficient) VALUES (?,?)");
    $stmt->execute([$nom, $coef]);
    header('Location: matiere.php');
    exit;
}

// Suppression
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM matiere WHERE id = ?")->execute([$id]);
    header('Location: matiere.php');
    exit;
}

$matieres = $pdo->query("SELECT * FROM matiere ORDER BY nom_matiere")->fetchAll();
?>

<h2>Matières</h2>

<div class="panel">
  <form method="post" class="form-inline">
    <input name="nom_matiere" placeholder="Nom matière" required>
    <input name="coefficient" type="number" step="0.1" value="1" required>
    <button class="btn" name="add_matiere">Ajouter</button>
  </form>

  <table class="table">
    <thead><tr><th>ID</th><th>Nom</th><th>Coef</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($matieres as $m): ?>
      <tr>
        <td><?= $m['id'] ?></td>
        <td><?= htmlspecialchars($m['nom_matiere']) ?></td>
        <td><?= $m['coefficient'] ?></td>
        <td><a href="?delete=<?= $m['id'] ?>" onclick="return confirm('Supprimer ?')">Suppr</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require 'includes/footer.php'; ?>
