<?php
// src/api/users.php
session_start();
require_once '../config/database.php';

if ($_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'list':
        $stmt = $pdo->query("SELECT id, name, email, phone, role, photo FROM users ORDER BY created_at DESC");
        echo json_encode($stmt->fetchAll());
        break;

    case 'create':
        $name = trim($_POST['name']);
        $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
        $role = in_array($_POST['role'], ['client', 'agent']) ? $_POST['role'] : 'client';

        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $_POST['phone'], $role]);

        echo json_encode(['success' => true]);
        break;

    case 'delete':
        $id = intval($_GET['id']);
        $pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
        echo json_encode(['success' => true]);
        break;
}