<?php
// src/includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../src/config/database.php';

// Determine current page
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'guest';
$user_name = $_SESSION['name'] ?? 'Guest';
$user_photo = $_SESSION['photo'] ?? '/codes/client_crm/public/asset/img/avatar.png';

// Notification count (safe DB query)
$unread_count = 0;
if (in_array($role, ['agent', 'client']) && isset($_SESSION['user_id']) && $pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT COUNT(*) FROM messages 
            WHERE receiver_id = ? AND read_status = 0
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $unread_count = (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        error_log('Unread messages query failed: ' . $e->getMessage());
        $unread_count = 0;
    }
}
?>

<!-- Loading Overlay -->
<div id="loader" class="position-fixed top-0 start-0 w-100 h-100 bg-white d-flex align-items-center justify-content-center" style="z-index: 9999; transition: opacity 0.3s;">
  <div class="spinner-border text-primary" role="status">
    <span class="visually-hidden">Loading...</span>
  </div>
</div>

<!-- Sticky Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark <?= $role === 'agent' ? 'bg-success' : 'bg-primary' ?> shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= $role === 'agent' ? 'agent.php' : 'index.php' ?>">
      <i class="bi bi-house-door-fill me-2"></i>
      <span class="d-none d-sm-inline">House Unlimited</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if ($role === 'client'): ?>
          <li class="nav-item"><a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php">Properties</a></li>
          <li class="nav-item"><a class="nav-link" href="#transactions">Transactions</a></li>
          <li class="nav-item"><a class="nav-link" href="#agent">My Agent</a></li>
          <li class="nav-item"><a class="nav-link" href="#docs">Documents</a></li>
        <?php endif; ?>

        <?php if ($role === 'agent'): ?>
          <li class="nav-item"><a class="nav-link <?= $current_page === 'agent.php' ? 'active' : '' ?>" href="agent.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="#listings">Listings</a></li>
          <li class="nav-item"><a class="nav-link" href="#appointments">Appointments</a></li>
        <?php endif; ?>

        <?php if ($role === 'admin'): ?>
          <li class="nav-item"><a class="nav-link <?= $current_page === 'admin.php' ? 'active' : '' ?>" href="admin.php">Admin Panel</a></li>
        <?php endif; ?>

        <!-- Messages -->
        <?php if (in_array($role, ['client', 'agent'])): ?>
          <li class="nav-item position-relative">
            <a class="nav-link" href="#messages" id="msg-link">
              <i class="bi bi-chat-dots"></i>
              <?php if ($unread_count > 0): ?>
                <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size: 0.65rem;">
                  <?= $unread_count ?>
                </span>
              <?php endif; ?>
            </a>
          </li>
        <?php endif; ?>

        <!-- User Dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
            <img src="<?= htmlspecialchars($user_photo) ?>" class="rounded-circle me-2" width="32" height="32" alt="User" onerror="this.src='/codes/client_crm/public/asset/img/avatar.png'">
            <span class="d-none d-md-inline"><?= htmlspecialchars($user_name) ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow">
            <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
            <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear me-2"></i>Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </li>

        <!-- Theme Toggle -->
        <li class="nav-item">
          <button id="theme-toggle" class="btn btn-outline-light btn-sm ms-2">
            <i class="bi bi-moon-stars-fill"></i>
          </button>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Toast Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
  <div id="liveToast" class="toast align-items-center text-white border-0" role="alert">
    <div class="d-flex">
      <div class="toast-body"></div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>