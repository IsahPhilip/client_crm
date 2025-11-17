<?php
// src/api/reports.php
session_start();
require_once '../config/database.php';
require_once '../../vendor/autoload.php';

use TCPDF;

$type = $_GET['type'] ?? 'sales';

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Write(0, strtoupper($type) . ' REPORT', '', 0, 'C');
$pdf->Ln(10);

switch ($type) {
    case 'sales':
        $stmt = $pdo->query("SELECT p.title, p.price, a.viewing_date FROM appointments a JOIN properties p ON a.property_id = p.id WHERE a.status = 'confirmed'");
        foreach ($stmt->fetchAll() as $row) {
            $pdf->Write(0, $row['title'] . ' - ₦' . number_format($row['price']) . ' on ' . date('d M Y', strtotime($row['viewing_date'])));
            $pdf->Ln();
        }
        break;
}

$pdf->Output($type . '_report.pdf', 'D');