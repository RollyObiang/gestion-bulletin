<?php
require 'includes/db.php';
session_start();

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username']);
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $u = $stmt->fetch();

    if ($u && password_verify($pass, $u['password'])) {
        $_SESSION['user'] = $u['username'];
        $_SESSION['role'] = $u['role'];
        header('Location: index.php');
        exit;
    } else {
        $message = 'Identifiants invalides';
    }
}

require 'includes/header.php';
?>

<h2>Connexion</h2>
<form method="post" class="form-simple">
  <input name="username" placeholder="Nom d'utilisateur" required>
  <input name="password" type="password" placeholder="Mot de passe" required>
  <button class="btn">Se connecter</button>
</form>
<?php if ($message): ?><p class="error"><?= htmlspecialchars($message) ?></p><?php endif; ?>

<?php require 'includes/footer.php'; ?>
