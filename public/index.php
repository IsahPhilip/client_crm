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
  <title>Find Your Dream Home | House Unlimited</title>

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

<!-- Hero Section with Search -->
<section class="hero bg-gradient text-white py-5" style="background: linear-gradient(135deg, #1e3a8a, #3b82f6);">
  <div class="container py-4" data-aos="fade-up">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h1 class="display-5 fw-bold">Find Your Perfect Home in Nigeria</h1>
        <p class="lead mb-4">Luxury duplexes, modern apartments, and prime land — all in one place.</p>
      </div>
      <div class="col-lg-6">
        <div class="card shadow-lg border-0">
          <div class="card-body p-4">
            <h5 class="card-title mb-3">Search Properties</h5>
            <form id="search-form">
              <div class="row g-3">
                <div class="col-md-6">
                  <input type="text" class="form-control" placeholder="Location (e.g. Lekki, Guzape)" id="location">
                </div>
                <div class="col-md-6">
                  <select class="form-select" id="type">
                    <option value="">All Types</option>
                    <option>Duplex</option>
                    <option>Apartment</option>
                    <option>Land</option>
                    <option>Commercial</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <select class="form-select" id="purpose">
                    <option value="">Buy or Rent</option>
                    <option value="sale">For Sale</option>
                    <option value="rent">For Rent</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <input type="number" class="form-control" placeholder="Max Price (₦M)" id="max-price">
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Search Properties
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Main Content -->
<div class="container-fluid py-5">
  <div class="row">
    <!-- Sidebar Filters -->
    <div class="col-lg-3">
      <div class="card shadow-sm" style="top: 100px;">
        <div class="card-body">
          <h5 class="card-title mb-3">
            <i class="bi bi-funnel-fill text-primary"></i> Filters
          </h5>

          <div class="mb-3">
            <label class="form-label fw-semibold">Price Range</label>
            <input type="range" class="form-range" min="5" max="500" value="200" id="price-slider">
            <div class="d-flex justify-content-between small text-muted">
              <span>₦5M</span>
              <span id="price-value">₦200M</span>
              <span>₦500M+</span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Bedrooms</label>
            <div class="btn-group w-100" role="group">
              <input type="checkbox" class="btn-check" id="bed1" autocomplete="off">
              <label class="btn btn-outline-secondary" for="bed1">1</label>

              <input type="checkbox" class="btn-check" id="bed2" autocomplete="off">
              <label class="btn btn-outline-secondary" for="bed2">2</label>

              <input type="checkbox" class="btn-check" id="bed3" autocomplete="off">
              <label class="btn btn-outline-secondary" for="bed3">3+</label>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Amenities</label>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="pool">
              <label class="form-check-label" for="pool">Swimming Pool</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="garden">
              <label class="form-check-label" for="garden">Garden</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="garage">
              <label class="form-check-label" for="garage">Garage</label>
            </div>
          </div>

          <button class="btn btn-outline-primary w-100" id="clear-filters">
            <i class="bi bi-arrow-counterclockwise"></i> Clear All
          </button>
        </div>
      </div>
    </div>

    <!-- Property Grid -->
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Available Properties <span class="text-muted small" id="result-count">(0)</span></h3>
        <select class="form-select w-auto" id="sort">
          <option value="latest">Latest</option>
          <option value="price-low">Price: Low to High</option>
          <option value="price-high">Price: High to Low</option>
        </select>
      </div>

      <div class="row" id="property-grid">
        <!-- JS will populate -->
      </div>

      <!-- Pagination -->
      <nav class="mt-4">
        <ul class="pagination justify-content-center" id="pagination">
          <!-- Generated by JS -->
        </ul>
      </nav>
    </div>
  </div>
</div>

<!-- Property Quick View Modal -->
<div class="modal fade" id="propertyModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modal-title">Property Title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="modal-carousel" class="carousel slide">
          <div class="carousel-inner" id="modal-images"></div>
          <button class="carousel-control-prev" type="button" data-bs-target="#modal-carousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#modal-carousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
        <div class="mt-3">
          <p><strong>Location:</strong> <span id="modal-location"></span></p>
          <p><strong>Price:</strong> <span id="modal-price" class="text-success fw-bold"></span></p>
          <p><strong>Features:</strong> <span id="modal-features"></span></p>
          <p id="modal-description"></p>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary" onclick="contactAgent()">Contact Agent</button>
        <button class="btn btn-primary" onclick="scheduleViewing()">Schedule Viewing</button>
      </div>
    </div>
  </div>
</div>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/2348012345678?text=Hi,%20I'm%20interested%20in%20a%20property" target="_blank"
   class="whatsapp-float btn btn-success btn-lg rounded-circle shadow-lg"
   style="position:fixed;bottom:20px;right:20px;z-index:1000;width:60px;height:60px;">
  <i class="bi bi-whatsapp fs-3"></i>
</a>

<?php include '../src/includes/footer.php'; ?>

<!-- Scripts (All in one place) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="assets/js/main.js"></script>

<script>
  // Initialize AOS
  AOS.init({ duration: 800, once: true });

  // Hide loader on page load
  window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    if (loader) {
      loader.style.opacity = '0';
      loader.style.pointerEvents = 'none';
      setTimeout(() => loader.style.display = 'none', 300);
    }
  });

  // Fallback: Force hide loader after 10 seconds
  setTimeout(() => {
    const loader = document.getElementById('loader');
    if (loader && getComputedStyle(loader).display !== 'none') {
      console.warn('Loader timeout: forcing hide');
      loader.style.opacity = '0';
      setTimeout(() => loader.style.display = 'none', 300);
    }
  }, 10000);

  // Theme Toggle
  const themeToggle = document.getElementById('theme-toggle');
  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const isDark = document.body.classList.toggle('dark-mode');
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
      const icon = themeToggle.querySelector('i');
      icon.classList.toggle('bi-moon-stars-fill');
      icon.classList.toggle('bi-sun-fill');
    });

    if (localStorage.getItem('theme') === 'dark') {
      document.body.classList.add('dark-mode');
      themeToggle.querySelector('i').classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
    }
  }

  // Toast
  function showToast(message, type = 'info') {
    const toast = document.getElementById('liveToast');
    if (!toast) return;
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.querySelector('.toast-body').textContent = message;
    new bootstrap.Toast(toast).show();
  }

  // PWA Install Prompt
  let deferredPrompt;
  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
  });

  // Service Worker
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('sw.js')
        .then(() => console.log('SW registered'))
        .catch(err => console.log('SW failed:', err));
    });
  }

  // Example: scheduleViewing (replace with real propertyId)
  async function scheduleViewing(propertyId = 1) {
    const { value: date } = await Swal.fire({
      title: 'Select Viewing Date',
      input: 'datetime-local',
      showCancelButton: true
    });

    if (!date) return;

    try {
      const res = await fetch('src/api/appointments.php?action=request_viewing', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `property_id=${propertyId}&viewing_date=${date}`
      });
      const data = await res.json();
      const appt_id = data.appt_id;

      const handler = PaystackPop.setup({
        key: 'pk_test_YOURKEY',
        email: 'client@example.com',
        amount: 500000,
        currency: 'NGN',
        ref: 'booking_' + appt_id,
        callback: function(response) {
          fetch('src/api/appointments.php?action=pay_booking', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ appt_id, ref: response.reference })
          });
          Swal.fire('Paid!', 'Booking confirmed.', 'success');
        }
      });
      handler.openIframe();
    } catch (err) {
      showToast('Booking failed. Try again.', 'danger');
    }
  }
</script>

</body>
</html>