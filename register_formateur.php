<?php
require 'includes/db.php';

// === INSCRIPTION DU FORMATEUR ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash ($_POST['password'], PASSWORD_DEFAULT); // Hachage du mot de passe
    $id_matiere = $_POST['id_matiere'];

    // 1️⃣ Insertion du formateur dans la table formateurs
    $stmt = $pdo->prepare("INSERT INTO formateur (nom, email, password, id_matiere) VALUES (?,?,?,?)");
    $stmt->execute([$nom, $email, $password, $id_matiere]);

    // 2️⃣ Récupération de l'ID du formateur qui vient d'être créé
    $new_id = $pdo->lastInsertId();

    // 3️⃣ Association du formateur à sa matière
    $stmt2 = $pdo->prepare("UPDATE matiere SET id_formateur = ? WHERE id = ?");
    $stmt2->execute([$new_id, $id_matiere]);

    $message = "✅ Formateur enregistré avec succès et matière liée !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription Formateur</title>
<style>
body {
    background: linear-gradient(135deg, #3a6186, #89253e);
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
}
.container {
    max-width: 420px;
    margin: 70px auto;
    background: #fff;
    padding: 35px 45px;
    border-radius: 15px;
    box-shadow: 0 8px 35px rgba(0,0,0,.25);
}
h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}
label {
    font-weight: 600;
    display: block;
    margin-top: 12px;
}
input, select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
    margin-top: 5px;
}
button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background-color: #3a6186;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}
button:hover {
    background-color: #2e4d68;
}
.message {
    text-align: center;
    background: #e2ffe5;
    color: #198754;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
    font-weight: 600;
}
a {
    display: block;
    text-align: center;
    margin-top: 10px;
    text-decoration: none;
    color: #3a6186;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="container">
    <h2>Créer un Formateur</h2>
    <?php if(isset($message)) echo "<div class='message'>$message</div>"; ?>

    <form method="POST">
        <label>Nom</label>
        <input type="text" name="nom" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mot de passe</label>
        <input type="password" name="password" required>

        <label>Matière enseignée</label>
        <select name="id_matiere" required>
            <?php
            $mat = $pdo->query("SELECT * FROM matiere WHERE id_formateur IS NULL ORDER BY nom_matiere");
            foreach($mat as $m){
                echo "<option value='".$m['id']."'>".$m['nom_matiere']."</option>";
            }
            ?>
        </select>

        <button type="submit">Créer le Formateur</button>
    </form>

    <a href="login_formateur.php">Se connecter</a>
    <a href="index.php">Retour à l'accueil</a>
</div>

</body>
</html>
