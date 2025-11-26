<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Gestion Bulletin</title>
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body>
<header class="main-header">
  <div class="container header-inner">
    <h1 class="brand"><a href="index.php">Gestion Bulletin</a></h1>
    <nav class="nav">
      <a href="index.php">Accueil</a>
      <a href="etudiant.php">Étudiants</a>
      <a href="matiere.php">Matières</a>
      <a href="evaluation.php">Saisir notes</a>
      <a href="bulletin.php">Bulletins</a>
      <?php if(!empty($_SESSION['user'])): ?>
        <a href="logout.php" class="btn small">Déconnexion (<?=htmlspecialchars($_SESSION['user'])?>)</a>
      <?php else: ?>
        <a href="login_formateur.php" class="btn small">Connexion</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
