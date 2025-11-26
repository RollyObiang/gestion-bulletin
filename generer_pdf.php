<?php
require 'includes/db.php';
require 'fpdf/fpdf.php';

if (!isset($_GET['id'])) die("ID étudiant manquant");
$id_etudiant = (int)$_GET['id'];

// ------------------- Récup infos étudiant -------------------
$stmt = $pdo->prepare("SELECT e.*, m.nom_metier 
                       FROM etudiant e 
                       LEFT JOIN metier m ON e.id_metier = m.id 
                       WHERE e.id = ?");
$stmt->execute([$id_etudiant]);
$etudiant = $stmt->fetch();
if (!$etudiant) die("Étudiant introuvable");

// ------------------- Récup notes avec formateur -------------------
$sql = "SELECT ma.nom_matiere, ma.coefficient, AVG(ev.note) AS note_moy, ev.formateur
        FROM matiere ma
        LEFT JOIN evaluation ev ON ev.id_matiere = ma.id AND ev.id_etudiant = ?
        GROUP BY ma.id
        ORDER BY ma.nom_matiere";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_etudiant]);
$notes = $stmt->fetchAll();

// ------------------- Calcul moyenne générale -------------------
$total_pts = 0;
$total_coeff = 0;
foreach($notes as $n){
    if ($n['note_moy'] !== null){
        $total_pts += $n['note_moy'] * $n['coefficient'];
        $total_coeff += $n['coefficient'];
    }
}
$moy_gen = $total_coeff > 0 ? round($total_pts / $total_coeff,2) : 0;

// ------------------- Fonction mention -------------------
function getMention($note){
    if ($note === '-' || $note === null) return '-';
    if ($note >= 16) return 'Tres Bien';
    if ($note >= 14) return 'Bien';
    if ($note >= 12) return 'Assez Bien';
    if ($note >= 10) return 'Passable';
    return 'Insuffisant';
}

// ------------------- PDF -------------------
$pdf = new FPDF();
$pdf->AddPage();

// ------------------- En-tête officiel -------------------
$pdf->SetFillColor(200,220,255); // bleu clair
$pdf->Rect(0,0,210,40,'F'); // rectangle en haut
$pdf->Image(__DIR__.'/fpdf/logo.png',10,10,25,25);
$pdf->SetFont('Arial','B',16);
$pdf->SetY(12);
$pdf->Cell(0,10,'CFEP-TIC',0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6,'Annee Academique : '.date('Y').'-'.(date('Y')+1),0,1,'C');
$pdf->Cell(0,6,'Bulletin Officiel de Notes',0,1,'C');
$pdf->Ln(20);

// ------------------- Infos étudiant -------------------
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6,'Nom : '.$etudiant['nom'].' '.$etudiant['prenom'],0,1);
$pdf->Cell(0,6,'Matricule : '.$etudiant['matricule'],0,1);
$pdf->Cell(0,6,'Filiere : '.$etudiant['nom_metier'],0,1);
$pdf->Ln(8);

// ------------------- Tableau Matières -------------------
$pdf->SetFont('Arial','B',12);
$header = ['Matiere', 'Note', 'Coeff', 'Total', 'Formateur', 'Mention'];
$w = [50, 20, 20, 20, 50, 30];
for($i=0;$i<count($header);$i++){
    $pdf->SetFillColor(180,200,230); // bleu plus foncé pour header
    $pdf->Cell($w[$i],10,$header[$i],1,0,'C',true);
}
$pdf->Ln();

$pdf->SetFont('Arial','',11);
$fill = false;
foreach($notes as $n){
    $note = ($n['note_moy'] !== null) ? round($n['note_moy'],2) : '-';
    $total = ($n['note_moy'] !== null) ? round($n['note_moy'] * $n['coefficient'],2) : '-';
    $mention = getMention($note);

    if($fill) $pdf->SetFillColor(230,230,230);
    else $pdf->SetFillColor(255,255,255);

    $pdf->Cell($w[0],10,$n['nom_matiere'],1,0,'L',true);
    $pdf->Cell($w[1],10,$note,1,0,'C',true);
    $pdf->Cell($w[2],10,$n['coefficient'],1,0,'C',true);
    $pdf->Cell($w[3],10,$total,1,0,'C',true);
    $pdf->Cell($w[4],10,$n['formateur'] ?? '-',1,0,'L',true);
    $pdf->Cell($w[5],10,$mention,1,0,'C',true);
    $pdf->Ln();
    $fill = !$fill;
}

// ------------------- Moyenne générale -------------------
$mention_gen = getMention($moy_gen);
$pdf->Ln(5);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,'Moyenne Generale : '.$moy_gen.' - Mention : '.$mention_gen,0,1);

// ------------------- Signature et cachet -------------------
$pdf->Ln(15);
$pdf->Cell(0,6,'',0,1);
$pdf->Cell(0,6,'Directeur General',0,1,'R');
$pdf->Image(__DIR__.'/fpdf/signature.png',150,$pdf->GetY(),40);
$pdf->Ln(20);

// ------------------- Génération PDF -------------------
$pdf->Output('I'); // afficher dans le navigateur
exit;
