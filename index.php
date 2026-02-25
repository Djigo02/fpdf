<?php
require('fpdf/fpdf.php');

// Créer le document
$pdf = new FPDF();
$pdf->AddPage();

// Définir la police
$pdf->SetFont('Arial', 'B', 16);

// Titre
$pdf->Cell(0, 10, 'Rapport de Vente', 0, 1, 'C');
$pdf->Ln(5);

// Contenu
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(150, 8, 'Nom du client : John Doe', 0, 2);
$pdf->Cell(0, 8, 'Date : ' . date('d/m/Y'), 0, 1);
$pdf->Ln(5);

// Tableau simple
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(80, 8, 'Produit', 1);
$pdf->Cell(30, 8, 'Quantite', 1);
$pdf->Cell(40, 8, 'Prix', 1);
$pdf->Ln();

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(80, 8, 'Clavier', 1);
$pdf->Cell(30, 8, '2', 1);
$pdf->Cell(40, 8, '10 000 FCFA', 1);
$pdf->Ln();

$pdf->Cell(80, 8, 'Souris', 1);
$pdf->Cell(30, 8, '1', 1);
$pdf->Cell(40, 8, '5 000 FCFA', 1);
$pdf->Ln(10);

// Total
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(110, 8, 'Total', 0);
$pdf->Cell(40, 8, '25 000 FCFA', 0);

// Générer le PDF dans le navigateur
$pdf->Output('I', 'rapport.pdf'); // I = afficher dans le navigateur
// $pdf->Output('D', 'rapport.pdf'); // D = forcer le téléchargement
// $pdf->Output('F', 'rapport.pdf'); // F = sauvegarder sur le serveur