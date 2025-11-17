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
  <title>Agent Dashboard | House Unlimited</title>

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

<!-- Hero Greeting -->
<section class="bg-gradient text-white py-5" style="background: linear-gradient(135deg, #16a34a, #22c55e);">
  <div class="container" data-aos="fade-up">
    <div class="row align-items-center">
      <div class="col-md-8">
        <h1 class="display-6 fw-bold">Welcome back, <?= htmlspecialchars($agent['name']) ?>!</h1>
        <p class="lead">Manage your listings, schedule viewings, and close deals faster.</p>
      </div>
      <div class="col-md-4 text-md-end">
        <button class="btn btn-light btn-lg shadow" data-bs-toggle="modal" data-bs-target="#addPropertyModal">
          <i class="bi bi-plus-circle me-2"></i>Add New Property
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Stats Cards -->
<div class="container py-5">
  <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
    <div class="col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center">
          <i class="bi bi-building fs-1 text-primary"></i>
          <h3 class="mt-3 mb-0"><?= $stats['total_listings'] ?></h3>
          <p class="text-muted small">Total Listings</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center">
          <i class="bi bi-check-circle fs-1 text-success"></i>
          <h3 class="mt-3 mb-0"><?= $stats['available'] ?></h3>
          <p class="text-muted small">Available</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center">
          <i class="bi bi-hourglass-split fs-1 text-warning"></i>
          <h3 class="mt-3 mb-0"><?= $stats['under_offer'] ?></h3>
          <p class="text-muted small">Under Offer</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm h-100">
        <div class="card-body text-center">
          <i class="bi bi-calendar-check fs-1 text-info"></i>
          <h3 class="mt-3 mb-0"><?= $stats['appointments_today'] ?></h3>
          <p class="text-muted small">Today's Viewings</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- My Listings -->
<section id="listings" class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3>My Property Listings</h3>
    <button class="btn btn-outline-secondary btn-sm" onclick="refreshListings()">
      <i class="bi bi-arrow-clockwise"></i> Refresh
    </button>
  </div>
  <div class="row" id="agent-properties">
    <!-- JS Loaded -->
  </div>
</section>

<!-- Appointments -->
<section id="appointments" class="container py-5 bg-light rounded-3">
  <h3>Upcoming Appointments</h3>
  <div id="appointments-list">
    <!-- JS Loaded -->
  </div>
</section>

<!-- Add Property Modal -->
<div class="modal fade" id="addPropertyModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Add New Property</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="add-property-form">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Title</label>
              <input type="text" class="form-control" name="title" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Price (₦)</label>
              <input type="number" class="form-control" name="price" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Location</label>
              <input type="text" class="form-control" name="location" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Bedrooms</label>
              <input type="number" class="form-control" name="bedrooms" min="1" value="1">
            </div>
            <div class="col-md-3">
              <label class="form-label">Bathrooms</label>
              <input type="number" class="form-control" name="bathrooms" min="1" value="1">
            </div>
            <div class="col-md-6">
              <label class="form-label">Property Type</label>
              <select class="form-select" name="property_type">
                <option>Duplex</option>
                <option>Apartment</option>
                <option>Land</option>
                <option>Commercial</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Purpose</label>
              <select class="form-select" name="type">
                <option value="sale">For Sale</option>
                <option value="rent">For Rent</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" rows="3"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Features (comma-separated)</label>
              <input type="text" class="form-control" name="features" placeholder="pool, garden, garage">
            </div>
            <div class="col-12">
              <label class="form-label">Upload Images</label>
              <input type="file" class="form-control" name="images[]" multiple accept="image/*">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Save Property</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Property Modal -->
<div class="modal fade" id="editPropertyModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Edit Property</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form id="edit-property-form">
        <input type="hidden" name="property_id" id="edit-property-id">
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Title</label>
              <input type="text" class="form-control" name="title" id="edit-title" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Price (₦)</label>
              <input type="number" class="form-control" name="price" id="edit-price" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Location</label>
              <input type="text" class="form-control" name="location" id="edit-location" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Bedrooms</label>
              <input type="number" class="form-control" name="bedrooms" id="edit-bedrooms" min="1">
            </div>
            <div class="col-md-3">
              <label class="form-label">Bathrooms</label>
              <input type="number" class="form-control" name="bathrooms" id="edit-bathrooms" min="1">
            </div>
            <div class="col-md-6">
              <label class="form-label">Property Type</label>
              <select class="form-select" name="property_type" id="edit-property-type">
                <option>Duplex</option>
                <option>Apartment</option>
                <option>Land</option>
                <option>Commercial</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Purpose</label>
              <select class="form-select" name="type" id="edit-type">
                <option value="sale">For Sale</option>
                <option value="rent">For Rent</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Description</label>
              <textarea class="form-control" name="description" id="edit-description" rows="3"></textarea>
            </div>
            <div class="col-12">
              <label class="form-label">Features (comma-separated)</label>
              <input type="text" class="form-control" name="features" id="edit-features">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Property</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Floating Action Button -->
<button class="btn btn-success btn-lg rounded-circle shadow-lg position-fixed" style="bottom:20px; right:20px; width:60px; height:60px; z-index:1000;"
        data-bs-toggle="modal" data-bs-target="#addPropertyModal">
  <i class="bi bi-plus fs-3"></i>
</button>

<?php include '../src/includes/footer.php'; ?>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({ duration: 800, once: true });

  // Theme Toggle
  document.getElementById('theme-toggle').addEventListener('click', () => {
    const isDark = document.body.classList.toggle('dark-mode');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    const icon = document.querySelector('#theme-toggle i');
    icon.classList.toggle('bi-moon-stars-fill');
    icon.classList.toggle('bi-sun-fill');
  });

  if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark-mode');
    document.querySelector('#theme-toggle i').classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
  }

  // Load Data
  document.addEventListener('DOMContentLoaded', () => {
    loadAgentProperties();
    loadAppointments();
  });

  async function loadAgentProperties() {
    const res = await fetch(`../src/api/properties.php?action=agent_list&agent_id=<?= $agentId ?>`);
    const properties = await res.json();
    const container = document.getElementById('agent-properties');

    if (properties.length === 0) {
      container.innerHTML = '<p class="text-muted">No listings yet. <a href="#" data-bs-toggle="modal" data-bs-target="#addPropertyModal">Add your first property</a>.</p>';
      return;
    }

    container.innerHTML = properties.map(p => `
      <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up">
        <div class="card h-100 border-0 shadow-sm">
          <img src="${p.primary_image || 'assets/img/placeholder.jpg'}" class="card-img-top" style="height:180px; object-fit:cover;">
          <div class="card-body d-flex flex-column">
            <h6 class="card-title">${p.title}</h6>
            <p class="text-muted small"><i class="bi bi-geo-alt"></i> ${p.location}</p>
            <p class="h6 text-success fw-bold">₦${formatPrice(p.price)}</p>
            <span class="badge ${p.status === 'available' ? 'bg-success' : 'bg-warning'} mb-2">${p.status}</span>
            <div class="mt-auto d-flex gap-1">
              <button class="btn btn-outline-primary btn-sm flex-fill" onclick="editProperty(${p.id})">Edit</button>
              <button class="btn btn-outline-danger btn-sm flex-fill" onclick="deleteProperty(${p.id})">Delete</button>
            </div>
          </div>
        </div>
      </div>
    `).join('');
  }

  async function loadAppointments() {
    const res = await fetch(`../src/api/appointments.php?action=agent_today&agent_id=<?= $agentId ?>`);
    const appointments = await res.json();
    const container = document.getElementById('appointments-list');

    if (appointments.length === 0) {
      container.innerHTML = '<p class="text-muted">No appointments scheduled for today.</p>';
      return;
    }

    container.innerHTML = appointments.map(a => `
      <div class="d-flex justify-content-between align-items-center p-3 mb-3 bg-white rounded shadow-sm">
        <div>
          <strong>${a.client_name}</strong> wants to view <strong>${a.property_title}</strong><br>
          <small class="text-muted"><i class="bi bi-clock"></i> ${formatDate(a.viewing_date)}</small>
        </div>
        <div>
          <button class="btn btn-sm btn-success" onclick="confirmAppointment(${a.id})">Confirm</button>
          <button class="btn btn-sm btn-outline-secondary" onclick="reschedule(${a.id})">Reschedule</button>
        </div>
      </div>
    `).join('');
  }

  function formatPrice(num) {
    const m = num / 1000000;
    return m % 1 === 0 ? m + 'M' : m.toFixed(1) + 'M';
  }

  function formatDate(date) {
    return new Date(date).toLocaleString('en-US', { weekday: 'short', hour: 'numeric', minute: '2-digit' });
  }

  function refreshListings() {
    loadAgentProperties();
  }

  // Modal Form Submit
  document.getElementById('add-property-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    formData.append('agent_id', <?= $agentId ?>);

    const res = await fetch('../src/api/properties.php?action=create', {
      method: 'POST',
      body: formData
    });
    const result = await res.json();

    if (result.success) {
      bootstrap.Modal.getInstance(document.getElementById('addPropertyModal')).hide();
      loadAgentProperties();
      alert('Property added successfully!');
    } else {
      alert('Error: ' + result.error);
    }
  });

    async function editProperty(id) {
        const res = await fetch(`../src/api/properties.php?action=get&id=${id}`);
        const p = await res.json();

        document.getElementById('edit-property-id').value = p.id;
        document.getElementById('edit-title').value = p.title;
        document.getElementById('edit-price').value = p.price;
        document.getElementById('edit-location').value = p.location;
        document.getElementById('edit-bedrooms').value = p.bedrooms;
        document.getElementById('edit-bathrooms').value = p.bathrooms;
        document.getElementById('edit-property-type').value = p.property_type;
        document.getElementById('edit-type').value = p.type;
        document.getElementById('edit-description').value = p.description;
        document.getElementById('edit-features').value = JSON.parse(p.features).join(', ');

        new bootstrap.Modal(document.getElementById('editPropertyModal')).show();
    }

    document.getElementById('edit-property-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);
        formData.append('action', 'update');

        const res = await fetch('../src/api/properties.php', {
            method: 'POST',
            body: formData
        });
        const result = await res.json();

        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('editPropertyModal')).hide();
            loadAgentProperties();
            showToast('Property updated!', 'success');
        }
        });

  function deleteProperty(id) {
    if (confirm('Delete this property?')) {
      fetch(`../src/api/properties.php?action=delete&id=${id}`, { method: 'DELETE' })
        .then(() => loadAgentProperties());
    }
  }

  function confirmAppointment(id) {
    fetch(`../src/api/appointments.php?action=confirm&id=${id}`, { method: 'POST' })
      .then(() => loadAppointments());
  }

  function reschedule(id) {
    alert(`Reschedule appointment #${id}`);
  }
</script>

</body>
</html>