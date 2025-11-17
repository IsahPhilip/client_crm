<?php
require '../../vendor/autoload.php';
require '../config/database.php';

$apptId = intval($_GET['appt_id']);
$stmt = $pdo->prepare("
    SELECT a.*, p.title, p.price, u1.name as client, u2.name as agent
    FROM appointments a
    JOIN properties p ON a.property_id = p.id
    JOIN users u1 ON a.client_id = u1.id
    JOIN users u2 ON a.agent_id = u2.id
    WHERE a.id = ?
");
$stmt->execute([$apptId]);
$data = $stmt->fetch();

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

$html = "
<h1>Property Viewing Agreement</h1>
<p><strong>Property:</strong> {$data['title']}</p>
<p><strong>Client:</strong> {$data['client']}</p>
<p><strong>Agent:</strong> {$data['agent']}</p>
<p><strong>Date:</strong> " . date('d M Y', strtotime($data['viewing_date'])) . "</p>
<p>Price: ₦" . number_format($data['price']) . "</p>
";

$pdf->writeHTML($html);
$pdf->Output('contract_' . $apptId . '.pdf', 'D');