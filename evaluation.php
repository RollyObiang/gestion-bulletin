<?php
session_start();
if(!isset($_SESSION['formateur_id'])){
    header("Location: login_formateur.php");
    exit();
}

require 'includes/db.php';

// matière du formateur connecté
$stmt = $pdo->prepare("SELECT * FROM matiere WHERE id_formateur = ?");
$stmt -> execute([$_SESSION['formateur_id']]);
$m = $stmt->fetch(); // UNE SEULE

// liste étudiants
$etudiants = $pdo->query("SELECT * FROM etudiant ORDER BY nom")->fetchAll();

if($_SERVER['REQUEST_METHOD']==='POST'){
    $id_etudiant = $_POST['id_etudiant'];
    $note = $_POST['note'];
    $type_eval = $_POST['type_eval'];
    $date_eval = $_POST['date_eval'];
    $formateur = $_SESSION['formateur_nom'];

    $stmt = $pdo->prepare("INSERT INTO evaluation (id_etudiant,id_matiere,note,type_eval,date_eval,formateur) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$id_etudiant,$m['id'],$note,$type_eval,$date_eval,$formateur]);

    $msg="✅ Note enregistrée";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Saisie Notes</title>
<style>
body{background:#ebf1ff;font-family:Arial;}
.cont{width:550px;margin:60px auto;background:#fff;padding:30px;border-radius:10px;box-shadow:0 0 15px rgba(0,0,0,.25);}
input,select{width:100%;padding:12px;margin-top:8px;border:1px solid #bbb;border-radius:6px;}
button{width:100%;padding:14px;background:#1fbf55;color:#fff;font-size:18px;border:none;border-radius:6px;margin-top:15px;font-weight:bold;}
.msg{background:#d8ffda;padding:10px;border-left:5px solid #1fbf55;font-weight:bold;}
.links{text-align:center;margin-top:25px;}
.links a{color:#1f7fff;font-weight:bold;font-size:16px;text-decoration:none;margin:0 10px;}
.links a:hover{text-decoration:underline;}
</style>
</head>
<body>

<div class="cont">
<h2>Saisie des Notes</h2>

<?php if(isset($msg)) echo "<div class='msg'>$msg</div>"; ?>

<form method="POST">

<label>Étudiant</label>
<select name="id_etudiant" required>
<?php foreach($etudiants as $e): ?>
<option value="<?= $e['id']?>"><?=htmlspecialchars($e['nom'].' '.$e['prenom'])?></option>
<?php endforeach; ?>
</select>

<label>Matière enseignée</label>
<input type="text" disabled value="<?= htmlspecialchars($m['nom_matiere']) ?>">

<label>Note</label>
<input type="number" step="0.01" name="note" required>

<label>Type</label>
<select name="type_eval">
<option value="CC">CC</option>
<option value="DS">DS</option>
<option value="EXAM">EXAM</option>
</select>

<label>Date</label>
<input type="date" name="date_eval" value="<?=date('Y-m-d')?>">

<button type="submit">Enregistrer</button>
</form>

<div class="links">
    <a href="index.php">🏠 Accueil</a> |
    <a href="logout.php">🚪 Déconnexion</a>
</div>

</div>
</body>
</html>
