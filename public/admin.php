<?php
// Restrict access to admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$adminId = $_SESSION['user_id'];

// Fetch admin stats
$stats = [
    'total_users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
    'total_agents' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'agent'")->fetchColumn(),
    'total_clients' => $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn(),
    'total_properties' => $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn(),
    'total_appointments' => $pdo->query("SELECT COUNT(*) FROM appointments")->fetchColumn(),
    'pending_appointments' => $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'pending'")->fetchColumn(),
    'revenue_today' => $pdo->query("SELECT COALESCE(SUM(p.price * 0.05), 0) FROM appointments a JOIN properties p ON a.property_id = p.id WHERE a.status = 'confirmed' AND DATE(a.viewing_date) = CURDATE()")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="House Unlimited - Premium Real Estate in Nigeria" />
  <meta name="theme-color" content="#1e40af" />
  
  <!-- Favicon -->
  <link rel="icon" href="assets/img/favicon.png" type="image/x-icon">

  <!-- Title -->
  <title>Admin Dashboard | House Unlimited</title>

  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- AOS Animations -->
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- Google Fonts: Inter -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- PWA Manifest -->
  <link rel="manifest" href="manifest.json">

  <!-- Custom CSS -->
  <link href="assets/css/style.css" rel="stylesheet"/>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Paystack -->
  <script src="https://js.paystack.co/v1/inline.js"></script>

  <!-- Pusher -->
  <script src="https://js.pusher.com/8.2/pusher.min.js"></script>
</head>
<body class="<?= $role === 'agent' ? 'bg-light' : '' ?>">

<?php include '../src/includes/header.php'; ?>

<div class="container-fluid py-5">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-lg-3 mb-4">
      <div class="card shadow-sm sticky-top" style="top: 100px;">
        <div class="card-body">
          <h5 class="card-title mb-3">
            <i class="bi bi-shield-lock-fill text-danger"></i> Admin Menu
          </h5>
          <div class="list-group list-group-flush">
            <a href="#dashboard" class="list-group-item list-group-item-action active">
              <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a href="#users" class="list-group-item list-group-item-action">
              <i class="bi bi-people me-2"></i>Manage Users
            </a>
            <a href="#properties" class="list-group-item list-group-item-action">
              <i class="bi bi-building me-2"></i>All Properties
            </a>
            <a href="#appointments" class="list-group-item list-group-item-action">
              <i class="bi bi-calendar-check me-2"></i>Appointments
            </a>
            <a href="#reports" class="list-group-item list-group-item-action">
              <i class="bi bi-graph-up me-2"></i>Reports
            </a>
            <a href="#settings" class="list-group-item list-group-item-action">
              <i class="bi bi-gear me-2"></i>Settings
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">

      <!-- Dashboard Section -->
      <section id="dashboard" class="mb-5">
        <h2 class="mb-4">Admin Dashboard</h2>
        <div class="row g-4" data-aos="fade-up">
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
              <div class="card-body">
                <i class="bi bi-people fs-1 text-primary"></i>
                <h3 class="mt-3 mb-0"><?= number_format($stats['total_users']) ?></h3>
                <p class="text-muted small">Total Users</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
              <div class="card-body">
                <i class="bi bi-person-badge fs-1 text-success"></i>
                <h3 class="mt-3 mb-0"><?= number_format($stats['total_agents']) ?></h3>
                <p class="text-muted small">Agents</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
              <div class="card-body">
                <i class="bi bi-person fs-1 text-info"></i>
                <h3 class="mt-3 mb-0"><?= number_format($stats['total_clients']) ?></h3>
                <p class="text-muted small">Clients</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
              <div class="card-body">
                <i class="bi bi-building fs-1 text-warning"></i>
                <h3 class="mt-3 mb-0"><?= number_format($stats['total_properties']) ?></h3>
                <p class="text-muted small">Properties</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
              <div class="card-body">
                <i class="bi bi-calendar-check fs-1 text-danger"></i>
                <h3 class="mt-3 mb-0"><?= number_format($stats['total_appointments']) ?></h3>
                <p class="text-muted small">Appointments</p>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100 text-center">
              <div class="card-body">
                <i class="bi bi-hourglass-split fs-1 text-secondary"></i>
                <h3 class="mt-3 mb-0"><?= number_format($stats['pending_appointments']) ?></h3>
                <p class="text-muted small">Pending</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Revenue Card -->
        <div class="card border-0 shadow-sm mt-4" data-aos="fade-up">
          <div class="card-body text-center">
            <h5>Today's Commission (5%)</h5>
            <h2 class="text-success fw-bold">₦<?= number_format($stats['revenue_today'], 2) ?></h2>
          </div>
        </div>
      </section>

      <!-- Users Section -->
      <section id="users" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h3>Manage Users</h3>
          <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-plus-circle me-2"></i>Add User
          </button>
        </div>
        <div class="card shadow-sm">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover" id="users-table">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- JS Loaded -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!-- Properties Section -->
      <section id="properties" class="mb-5">
        <h3>All Properties</h3>
        <div class="row" id="admin-properties">
          <!-- JS Loaded -->
        </div>
      </section>

      <!-- Appointments Section -->
      <section id="appointments" class="mb-5">
        <h3>Appointments</h3>
        <div class="table-responsive">
          <table class="table table-striped" id="appointments-table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Property</th>
                <th>Client</th>
                <th>Agent</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- JS Loaded -->
            </tbody>
          </table>
        </div>
      </section>

      <!-- Reports Section -->
      <section id="reports" class="mb-5">
        <h3>Generate Reports</h3>
        <div class="row g-3">
          <div class="col-md-4">
            <button class="btn btn-outline-primary w-100" onclick="generateReport('sales')">
              <i class="bi bi-currency-exchange me-2"></i>Sales Report
            </button>
          </div>
          <div class="col-md-4">
            <button class="btn btn-outline-success w-100" onclick="generateReport('viewings')">
              <i class="bi bi-eye me-2"></i>Viewings Report
            </button>
          </div>
          <div class="col-md-4">
            <button class="btn btn-outline-info w-100" onclick="generateReport('agents')">
              <i class="bi bi-person-badge me-2"></i>Agent Performance
            </button>
          </div>
        </div>
      </section>

    </div>
  </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Add New User</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="add-user-form">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control" name="phone">
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select class="form-select" name="role">
              <option value="client">Client</option>
              <option value="agent">Agent</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include '../src/includes/footer.php'; ?>

<script>
// Load Data
document.addEventListener('DOMContentLoaded', () => {
  loadUsers();
  loadAdminProperties();
  loadAppointments();
});

// Load Users
async function loadUsers() {
  const res = await fetch('../src/api/users.php?action=list');
  const users = await res.json();
  const tbody = document.querySelector('#users-table tbody');
  tbody.innerHTML = users.map(u => `
    <tr>
      <td>${u.id}</td>
      <td><img src="${u.photo || 'assets/img/avatar.jpg'}" width="30" class="rounded-circle me-2">${u.name}</td>
      <td>${u.email}</td>
      <td>${u.phone || '—'}</td>
      <td><span class="badge bg-${u.role === 'admin' ? 'danger' : u.role === 'agent' ? 'success' : 'primary'}">${u.role}</span></td>
      <td><span class="badge bg-${u.status === 'active' ? 'success' : 'secondary'}">${u.status || 'active'}</span></td>
      <td>
        <button class="btn btn-sm btn-outline-primary" onclick="editUser(${u.id})">Edit</button>
        <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(${u.id})">Delete</button>
      </td>
    </tr>
  `).join('');
}

// Load Properties
async function loadAdminProperties() {
  const res = await fetch('../src/api/properties.php?action=admin_list');
  const props = await res.json();
  const container = document.getElementById('admin-properties');
  container.innerHTML = props.map(p => `
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="${p.primary_image || 'assets/img/placeholder.jpg'}" class="card-img-top" style="height:180px; object-fit:cover;">
        <div class="card-body">
          <h6>${p.title}</h6>
          <p class="small text-muted"><i class="bi bi-geo-alt"></i> ${p.location}</p>
          <p class="h6 text-success">₦${formatPrice(p.price)}</p>
          <span class="badge bg-${p.status === 'available' ? 'success' : 'warning'}">${p.status}</span>
        </div>
      </div>
    </div>
  `).join('');
}

// Load Appointments
async function loadAppointments() {
  const res = await fetch('../src/api/appointments.php?action=admin_list');
  const appts = await res.json();
  const tbody = document.querySelector('#appointments-table tbody');
  tbody.innerHTML = appts.map(a => `
    <tr>
      <td>${a.id}</td>
      <td>${a.title}</td>
      <td>${a.client}</td>
      <td>${a.agent}</td>
      <td>${new Date(a.viewing_date).toLocaleString()}</td>
      <td><span class="badge bg-${a.status === 'confirmed' ? 'success' : a.status === 'pending' ? 'warning' : 'secondary'}">${a.status}</span></td>
      <td>
        <button class="btn btn-sm btn-outline-info" onclick="window.open('../src/api/generate_contract.php?appt_id=${a.id}')">
          PDF
        </button>
      </td>
    </tr>
  `).join('');
}

// Add User
document.getElementById('add-user-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const formData = new FormData(e.target);
  formData.append('action', 'create');

  const res = await fetch('../src/api/users.php', {
    method: 'POST',
    body: formData
  });
  const result = await res.json();

  if (result.success) {
    bootstrap.Modal.getInstance(document.getElementById('addUserModal')).hide();
    loadUsers();
    showToast('User added!', 'success');
  }
});

function editUser(id) {
  alert(`Edit user #${id}`);
}

function deleteUser(id) {
  if (confirm('Delete this user?')) {
    fetch(`../src/api/users.php?action=delete&id=${id}`, { method: 'DELETE' })
      .then(() => loadUsers());
  }
}

function generateReport(type) {
  window.open(`../src/api/reports.php?type=${type}`, '_blank');
}

function formatPrice(num) {
  const m = num / 1000000;
  return m % 1 === 0 ? m + 'M' : m.toFixed(1) + 'M';
}
</script>
</body>
</html>