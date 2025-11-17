<?php
// src/api/appointments.php
session_start();
require_once '../config/database.php';
require_once '../utils/helpers.php';

// Autoload for Pusher, TCPDF, etc.
require_once '../../vendor/autoload.php';

header('Content-Type: application/json');

// Role-based access
$role = $_SESSION['role'] ?? '';
$userId = $_SESSION['user_id'] ?? 0;

if (!$userId || !in_array($role, ['client', 'agent', 'admin'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {

    // === CLIENT: Request Viewing + Paystack Booking ===
    case 'request_viewing':
        if ($role !== 'client') {
            echo json_encode(['error' => 'Client only']);
            break;
        }

        $propertyId = intval($_POST['property_id'] ?? 0);
        $viewingDate = $_POST['viewing_date'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        if ($propertyId <= 0 || empty($viewingDate)) {
            echo json_encode(['error' => 'Invalid data']);
            break;
        }

        // Get agent
        $stmt = $pdo->prepare("SELECT agent_id FROM properties WHERE id = ? AND status = 'available'");
        $stmt->execute([$propertyId]);
        $agentId = $stmt->fetchColumn();

        if (!$agentId) {
            echo json_encode(['error' => 'Property not available']);
            break;
        }

        // Insert pending appointment
        $stmt = $pdo->prepare("
            INSERT INTO appointments 
            (property_id, client_id, agent_id, viewing_date, notes, status) 
            VALUES (?, ?, ?, ?, ?, 'pending')
        ");
        $stmt->execute([$propertyId, $userId, $agentId, $viewingDate, $notes]);
        $apptId = $pdo->lastInsertId();

        echo json_encode(['success' => true, 'appt_id' => $apptId]);
        break;

    // === CLIENT: Pay Booking Fee ===
    case 'pay_booking':
        if ($role !== 'client') {
            echo json_encode(['error' => 'Client only']);
            break;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $apptId = intval($data['appt_id'] ?? 0);
        $reference = $data['ref'] ?? '';

        if ($apptId <= 0 || empty($reference)) {
            echo json_encode(['error' => 'Invalid payment']);
            break;
        }

        // Verify with Paystack
        $secret_key = 'sk_test_xxx'; // Replace
        $url = "https://api.paystack.co/transaction/verify/{$reference}";
        $result = json_decode(file_get_contents($url, false, stream_context_create([
            'http' => [
                'header' => "Authorization: Bearer {$secret_key}\r\n"
            ]
        ])));

        if ($result->data->status === 'success' && $result->data->amount == 500000) {
            $pdo->prepare("UPDATE appointments SET status = 'confirmed', payment_ref = ? WHERE id = ? AND client_id = ?")
                ->execute([$reference, $apptId, $userId]);

            // Notify agent via Pusher
            $pusher = new Pusher\Pusher(
                'APP_KEY', 'APP_SECRET', 'APP_ID', ['cluster' => 'eu']
            );
            $pusher->trigger("agent-{$agentId}", 'new-booking', [
                'appt_id' => $apptId,
                'client_id' => $userId,
                'message' => 'New confirmed viewing!'
            ]);

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Payment failed']);
        }
        break;

    // === AGENT: Get Today's Appointments ===
    case 'agent_today':
        if ($role !== 'agent') {
            echo json_encode(['error' => 'Agent only']);
            break;
        }

        $stmt = $pdo->prepare("
            SELECT a.*, p.title as property_title, u.name as client_name
            FROM appointments a
            JOIN properties p ON a.property_id = p.id
            JOIN users u ON a.client_id = u.id
            WHERE a.agent_id = ? AND DATE(a.viewing_date) = CURDATE()
            ORDER BY a.viewing_date
        ");
        $stmt->execute([$userId]);
        echo json_encode($stmt->fetchAll());
        break;

    // === AGENT: Confirm Appointment ===
    case 'confirm':
        if ($role !== 'agent') {
            echo json_encode(['error' => 'Agent only']);
            break;
        }

        $apptId = intval($_POST['id'] ?? 0);
        $pdo->prepare("UPDATE appointments SET status = 'confirmed' WHERE id = ? AND agent_id = ?")
            ->execute([$apptId, $userId]);

        echo json_encode(['success' => true]);
        break;

    // === AGENT: Reschedule ===
    case 'reschedule':
        if ($role !== 'agent') {
            echo json_encode(['error' => 'Agent only']);
            break;
        }

        $apptId = intval($_POST['id'] ?? 0);
        $newDate = $_POST['new_date'] ?? '';

        $stmt = $pdo->prepare("UPDATE appointments SET viewing_date = ?, status = 'pending' WHERE id = ? AND agent_id = ?");
        $stmt->execute([$newDate, $apptId, $userId]);

        echo json_encode(['success' => true]);
        break;

    // === ADMIN: All Appointments ===
    case 'admin_list':
        if ($role !== 'admin') {
            echo json_encode(['error' => 'Admin only']);
            break;
        }

        $stmt = $pdo->query("
            SELECT a.*, p.title, u1.name as client, u2.name as agent
            FROM appointments a
            JOIN properties p ON a.property_id = p.id
            JOIN users u1 ON a.client_id = u1.id
            JOIN users u2 ON a.agent_id = u2.id
            ORDER BY a.created_at DESC
        ");
        echo json_encode($stmt->fetchAll());
        break;

    default:
        echo json_encode(['error' => 'Invalid action']);
}