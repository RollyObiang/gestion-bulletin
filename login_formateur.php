<?php
session_start();
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM formateur WHERE email = ?");
    $stmt->execute([$email]);
    $formateur = $stmt->fetch();

    if ($formateur && password_verify($pass, $formateur['password'])) {
        // Mot de passe correct
        $_SESSION['formateur_id'] = $formateur['id'];
        $_SESSION['formateur_nom'] = $formateur['nom'];
        header("Location: evaluation.php");
        exit();
    } else {
        $error = "Email ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion Formateur</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f0f2f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin:0;
}
.container {
    background: white;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    width: 380px;
}
h2 {
    text-align: center;
    color: #333;
    margin-bottom: 20px;
}
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}
button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
}
button:hover {
    background-color: #0056b3;
}
.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
.success {
    color: green;
    text-align: center;
    margin-bottom: 10px;
}
p {
    text-align: center;
    margin-top: 12px;
}
a {
    color: #007bff;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="container">
<h2>Connexion Formateur</h2>
<?php
if(isset($_GET['registered'])) echo "<div class='success'>Inscription réussie, connectez-vous !</div>";
if(isset($error)) echo "<div class='error'>$error</div>";
?>
<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
</form>
<p>Pas encore inscrit ? <a href="register_formateur.php">S'inscrire</a></p>
<p>Retour à l'accueil <a href="index.php">Accueil</a></p>
</div>
</body>
</html>
