<?php
// src/auth/magic-link.php
ob_start(); // Capture any accidental output
session_start();
require_once '../config/database.php';
require_once '../utils/helpers.php';

// Set JSON header early
header('Content-Type: application/json');

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$role = in_array($_POST['role'] ?? '', ['client', 'agent']) ? $_POST['role'] : 'client';

if (!$email) {
    echo json_encode(['error' => 'Valid email is required']);
    exit;
}

// === USER EXISTS OR CREATE ===
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$userId = $stmt->fetchColumn();

if (!$userId) {
    if (empty($name)) {
        echo json_encode(['error' => 'Name is required for new users']);
        exit;
    }
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $role]);
    $userId = $pdo->lastInsertId();
}

// === GENERATE MAGIC TOKEN ===
$token = bin2hex(random_bytes(32));
$expires = date('Y-m-d H:i:s', strtotime('+15 minutes'));

$stmt = $pdo->prepare("UPDATE users SET magic_token = ?, token_expires = ? WHERE id = ?");
$stmt->execute([$token, $expires, $userId]);

// === SEND EMAIL ===
$loginUrl = "https://yourdomain.com/public/login.php?token=$token"; // CHANGE TO YOUR DOMAIN

try {
    // Load PHPMailer
    require_once '../../vendor/autoload.php';
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    // === SMTP CONFIG (Use Brevo, Gmail, etc.) ===
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';           // Update
    $mail->SMTPAuth   = true;
    $mail->Username   = 'isahphilip50@gmail.com';     // Update
    $mail->Password   = 'gkzm fzmq plbc hozq';        // Update
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('no-reply@houseunlimited.ng', 'House Unlimited');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = 'Your Magic Login Link';
    $mail->Body    = "
        <h2>Hello!</h2>
        <p>Click below to log in securely:</p>
        <p style='text-align:center;'>
          <a href='$loginUrl' style='background:#1e40af;color:white;padding:15px 30px;text-decoration:none;border-radius:8px;font-weight:bold;display:inline-block;'>
            Login Now
          </a>
        </p>
        <p><small>This link expires in <strong>15 minutes</strong>.</small></p>
    ";

    $mail->send();
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    // Log error, don't expose to user
    error_log("Magic link email failed: " . $e->getMessage());
    echo json_encode(['error' => 'Failed to send login link. Please try again.']);
}

ob_end_flush();
exit;