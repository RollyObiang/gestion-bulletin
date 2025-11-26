<?php
require 'includes/db.php';
require 'includes/header.php';
?>
<section class="hero">
  <h2>Bienvenue sur l'application de gestion des bulletins</h2>
  <p>Gérer les étudiants, saisir les notes, calculs automatiques et générer les bulletins en PDF.</p>
</section>

<section class="cards">
  <div class="card">
    <h3>Étudiants</h3>
    <p>Ajouter, modifier ou supprimer des étudiants.</p>
    <a href="etudiant.php" class="btn">Gérer</a>
  </div>
  <div class="card">
    <h3>Matières</h3>
    <p>Définir matières et coefficients.</p>
    <a href="matiere.php" class="btn">Gérer</a>
  </div>
  <div class="card">
    <h3>Evaluations</h3>
    <p>Saisir les notes par étudiant et matière.</p>
    <a href="evaluation.php" class="btn">Saisir</a>
  </div>
   <div class="card">
    <h3>Gestion de matières</h3>
    <p>Associer ou retirer une matière à un formateur.</p>
    <a href="gestion_matieres.php" class="btn">Gérer</a>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
