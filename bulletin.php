<?php
require 'includes/db.php';
require 'includes/header.php';

// Si pas d'id -> liste étudiants pour choisir
if (!isset($_GET['id'])) {
    $etudiants = $pdo->query("SELECT id, matricule, nom, prenom FROM etudiant ORDER BY nom")->fetchAll();
    ?>
    <h2>Sélectionner un étudiant</h2>
    <ul>
      <?php foreach($etudiants as $e): ?>
        <li><a href="bulletin.php?id=<?= $e['id'] ?>"><?= htmlspecialchars($e['nom'].' '.$e['prenom'].' ('.$e['matricule'].')') ?></a></li>
      <?php endforeach; ?>
    </ul>
    <?php
    require 'includes/footer.php';
    exit;
}

$id_etudiant = (int)$_GET['id'];

// Récup étudiant
$stmt = $pdo->prepare("SELECT e.*, m.nom_metier FROM etudiant e LEFT JOIN metier m ON e.id_metier = m.id WHERE e.id = ?");
$stmt->execute([$id_etudiant]);
$etudiant = $stmt->fetch();
if (!$etudiant) {
    echo "<p>Étudiant non trouvé.</p>";
    require 'includes/footer.php';
    exit;
}

// Récupération des notes par matière (avg)
$sql = "SELECT ma.id AS id_matiere, ma.nom_matiere, ma.coefficient, AVG(ev.note) AS note_moy
        FROM matiere ma
        LEFT JOIN evaluation ev ON ev.id_matiere = ma.id AND ev.id_etudiant = ?
        GROUP BY ma.id
        ORDER BY ma.nom_matiere";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_etudiant]);
$notes = $stmt->fetchAll();

// Calcul moyenne pondérée
$total_points = 0;
$total_coeff = 0;
foreach ($notes as $n) {
    if ($n['note_moy'] !== null) {
        $total_points += $n['note_moy'] * $n['coefficient'];
        $total_coeff += $n['coefficient'];
    }
}
$moyenne = $total_coeff ? ($total_points / $total_coeff) : 0;

// Mention
$mention = 'Sans mention';
if ($moyenne >= 16) $mention = 'Très bien';
elseif ($moyenne >= 14) $mention = 'Bien';
elseif ($moyenne >= 12) $mention = 'Assez bien';
elseif ($moyenne >= 10) $mention = 'Passable';
else $mention = 'Ajourné';

// Enregistrement historique du bulletin
$ins = $pdo->prepare("INSERT INTO bulletin (id_etudiant, moyenne_generale, mention) VALUES (?,?,?)");
$ins->execute([$id_etudiant, round($moyenne,2), $mention]);
?>

<h2>Bulletin de <?= htmlspecialchars($etudiant['nom'].' '.$etudiant['prenom']) ?></h2>

<div class="bulletin">
  <table class="table">
    <thead>
      <tr><th>Matière</th><th>Note moyenne</th><th>Coefficient</th><th>Total</th></tr>
    </thead>
    <tbody>
      <?php foreach($notes as $n): ?>
      <tr>
        <td><?= htmlspecialchars($n['nom_matiere']) ?></td>
        <td><?= $n['note_moy'] !== null ? round($n['note_moy'],2) : '-' ?></td>
        <td><?= $n['coefficient'] ?></td>
        <td><?= $n['note_moy'] !== null ? round($n['note_moy'] * $n['coefficient'],2) : '-' ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="summary">
    <p><strong>Moyenne générale : </strong><?= round($moyenne,2) ?></p>
    <p><strong>Mention : </strong><?= $mention ?></p>
  <a href="generer_pdf.php?id=<?= $id_etudiant ?>">Imprimer PDF</a>

  </div>
</div>

<?php require 'includes/footer.php'; ?>
