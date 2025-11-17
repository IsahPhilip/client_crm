<?php
require '../../vendor/autoload.php';
require '../config/database.php';

$pusher = new Pusher\Pusher(
    'APP_KEY', 'APP_SECRET', 'APP_ID', ['cluster' => 'eu']
);

if ($_POST['action'] === 'send') {
    $msg = trim($_POST['message']);
    $sender = $_SESSION['user_id'];
    $receiver = $_POST['receiver_id'];
    $propertyId = $_POST['property_id'] ?? null;

    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, property_id, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$sender, $receiver, $propertyId, $msg]);
    $msgId = $pdo->lastInsertId();

    $pusher->trigger('chat-' . min($sender, $receiver) . '-' . max($sender, $receiver), 'new-message', [
        'id' => $msgId,
        'message' => $msg,
        'sender' => $sender,
        'time' => date('H:i')
    ]);
}