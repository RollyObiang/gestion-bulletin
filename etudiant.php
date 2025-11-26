<?php
require 'includes/db.php';
require 'includes/header.php';

// Ajout étudiant
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $matricule = trim($_POST['matricule']);
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $date_naissance = $_POST['date_naissance'] ?: null;
    $sexe = $_POST['sexe'] ?? 'H';
    $id_metier = $_POST['id_metier'] ?: null;

    $stmt = $pdo->prepare("INSERT INTO etudiant (matricule, nom, prenom, date_naissance, sexe, id_metier) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$matricule, $nom, $prenom, $date_naissance, $sexe, $id_metier]);

    header('Location: etudiant.php');
    exit;
}

// Suppression
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM etudiant WHERE id = ?")->execute([$id]);
    header('Location: etudiant.php');
    exit;
}

// Récupération
$etudiants = $pdo->query("SELECT e.*, m.nom_metier FROM etudiant e LEFT JOIN metier m ON e.id_metier = m.id ORDER BY e.nom")->fetchAll();
$metiers = $pdo->query("SELECT * FROM metier ORDER BY nom_metier")->fetchAll();
?>

<h2>Étudiants</h2>

<div class="panel">
  <form method="post" class="form-inline">
    <input name="matricule" placeholder="Matricule" required>
    <input name="nom" placeholder="Nom" required>
    <input name="prenom" placeholder="Prénom" required>
    <input name="date_naissance" type="date">
    <select name="sexe">
      <option value="H">H</option>
      <option value="F">F</option>
    </select>
    <select name="id_metier">
      <option value="">--Filière--</option>
      <?php foreach($metiers as $m): ?>
        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['nom_metier']) ?></option>
      <?php endforeach; ?>
    </select>
    <input type="hidden" name="action" value="add">
    <button class="btn">Ajouter</button>
  </form>

  <table class="table">
    <thead><tr><th>ID</th><th>Matricule</th><th>Nom</th><th>Prénom</th><th>Filière</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach($etudiants as $e): ?>
      <tr>
        <td><?= $e['id'] ?></td>
        <td><?= htmlspecialchars($e['matricule']) ?></td>
        <td><?= htmlspecialchars($e['nom']) ?></td>
        <td><?= htmlspecialchars($e['prenom']) ?></td>
        <td><?= htmlspecialchars($e['nom_metier']) ?></td>
        <td>
          <a href="bulletin.php?id=<?= $e['id'] ?>">Bulletin</a>
           |<a href="edit_etudiant.php?id=<?= $e['id']; ?>" class="btn btn-edit">Éditer</a>
          <a href="?delete=<?= $e['id'] ?>" onclick="return confirm('Supprimer cet étudiant ?')">Supprimer</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require 'includes/footer.php'; ?>
