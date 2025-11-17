// assets/js/main.js - FIXED VERSION
let properties = [];
let filtered = [];
const itemsPerPage = 6;
let currentPage = 1;

document.addEventListener('DOMContentLoaded', () => {
  loadProperties();        // This will now populate `properties` and render
  setupEventListeners();
});

function setupEventListeners() {
  document.getElementById('search-form')?.addEventListener('submit', e => {
    e.preventDefault();
    applyFilters();
  });

  document.getElementById('sort')?.addEventListener('change', applyFilters);
  
  document.getElementById('price-slider')?.addEventListener('input', function () {
    document.getElementById('price-value').textContent = `₦${this.value}M`;
    applyFilters();
  });

  document.getElementById('clear-filters')?.addEventListener('click', () => {
    document.getElementById('location').value = '';
    document.getElementById('type').value = '';
    document.getElementById('purpose').value = '';
    document.getElementById('max-price').value = '';
    document.getElementById('price-slider').value = 200;
    document.getElementById('price-value').textContent = '₦200M';

    // Uncheck all checkboxes
    document.querySelectorAll('input[type=checkbox]').forEach(c => c.checked = false);

    applyFilters();
  });
}

// FIXED: Now correctly saves to global `properties` and uses modern renderer
async function loadProperties() {
  try {
    const response = await fetch("../../src/api/properties.php?action=public_list");
    
    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    const data = await response.json();

    // Critical fix: assign to global variable
    properties = Array.isArray(data) ? data : [];
    filtered = [...properties]; // initial filtered = all

    document.getElementById('result-count').textContent = `(${properties.length})`;

    if (properties.length === 0) {
      document.getElementById('property-grid').innerHTML = 
        `<div class="col-12 text-center text-muted py-5">
          <h5>No properties available at the moment.</h5>
          <p>Please check back later or contact us.</p>
        </div>`;
      document.getElementById('pagination').innerHTML = '';
      return;
    }

    // Now render using the proper system
    renderProperties();

  } catch (error) {
    console.error("Error loading properties:", error);
    document.getElementById('property-grid').innerHTML = 
      `<div class="col-12 text-center text-danger">Failed to load properties. Please try again later.</div>`;
  }
}

function applyFilters() {
  const location = (document.getElementById('location')?.value || '').toLowerCase().trim();
  const type = document.getElementById('type')?.value || '';
  const purpose = document.getElementById('purpose')?.value || '';
  const maxPriceInput = (document.getElementById('max-price')?.value || '') * 1_000_000 || Infinity;
  const sliderPrice = (document.getElementById('price-slider')?.value || 500) * 1_000_000;

  const maxPrice = Math.min(maxPriceInput, sliderPrice);

  filtered = properties.filter(p => {
    const matchesLocation = !location || (p.location || '').toLowerCase().includes(location);
    const matchesType = !type || p.property_type === type;
    const matchesPurpose = !purpose || p.type === purpose;
    const matchesPrice = p.price <= maxPrice;

    return matchesLocation && matchesType && matchesPurpose && matchesPrice;
  });

  // Sorting
  const sort = document.getElementById('sort')?.value || 'latest';
  filtered.sort((a, b) => {
    if (sort === 'price-low') return a.price - b.price;
    if (sort === 'price-high') return b.price - a.price;
    return new Date(b.created_at) - new Date(a.created_at); // latest first
  });

  currentPage = 1;
  renderProperties();
}

function renderProperties() {
  const grid = document.getElementById('property-grid');
  const start = (currentPage - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  const pageItems = filtered.slice(start, end);

  if (pageItems.length === 0) {
    grid.innerHTML = `<div class="col-12 text-center text-muted py-5">No properties match your filters.</div>`;
    document.getElementById('pagination').innerHTML = '';
    document.getElementById('result-count').textContent = `(0)`;
    return;
  }

  grid.innerHTML = pageItems.map(p => `
    <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up">
      <div class="card property-card h-100 shadow-sm border-0">
        <img src="public/${p.primary_image || 'assets/img/placeholder.jpg'}" 
             class="card-img-top" alt="${escapeHtml(p.title)}" style="height:200px; object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <h6 class="card-title mb-0">${escapeHtml(p.title)}</h6>
            <span class="badge ${p.status === 'available' ? 'bg-success' : 'bg-secondary'}">
              ${p.status || 'Available'}
            </span>
          </div>
          <p class="text-muted small">
            <i class="bi bi-geo-alt-fill"></i> ${escapeHtml(p.location || 'Nigeria')}
          </p>
          <p class="h5 text-primary fw-bold">₦${formatPrice(p.price)}</p>
          <p class="text-muted small">
            ${p.bedrooms > 0 ? p.bedrooms + ' bed' : ''} 
            ${p.bathrooms > 0 ? ' • ' + p.bathrooms + ' bath' : ''}
          </p>
          <div class="mt-auto d-flex gap-2">
            <button class="btn btn-outline-primary btn-sm flex-fill" onclick="openModal(${p.id})">
              Quick View
            </button>
            <button class="btn btn-primary btn-sm flex-fill" onclick="scheduleViewing(${p.id})">
              Book Viewing
            </button>
          </div>
        </div>
      </div>
    </div>
  `).join('');

  document.getElementById('result-count').textContent = `(${filtered.length})`;
  renderPagination();
}

function renderPagination() {
  const totalPages = Math.ceil(filtered.length / itemsPerPage);
  const pagination = document.getElementById('pagination');
  pagination.innerHTML = '';

  if (totalPages <= 1) return;

  for (let i = 1; i <= totalPages; i++) {
    pagination.innerHTML += `
      <li class="page-item ${i === currentPage ? 'active' : ''}">
        <a class="page-link" href="#" onclick="currentPage = ${i}; renderProperties(); return false;">${i}</a>
      </li>
    `;
  }
}

function formatPrice(num) {
  if (!num) return '0M';
  const m = num / 1_000_000;
  return m % 1 === 0 ? `${m}M` : m.toFixed(1) + 'M';
}

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}

// Modal & Actions
function openModal(id) {
  const p = properties.find(x => x.id == id);
  if (!p) return;

  document.getElementById('modal-title').textContent = p.title;
  document.getElementById('modal-location').textContent = p.location || 'N/A';
  document.getElementById('modal-price').textContent = `₦${formatPrice(p.price)}`;
  document.getElementById('modal-features').textContent = 
    Array.isArray(p.features) ? p.features.join(' • ') : 'None';
  document.getElementById('modal-description').textContent = p.description || 'No description available.';

  const carouselInner = document.getElementById('modal-images');
  carouselInner.innerHTML = `
    <div class="carousel-item active">
      <img src="public/${p.primary_image || 'assets/img/placeholder.jpg'}" class="d-block w-100" style="max-height:400px; object-fit:cover;" alt="${escapeHtml(p.title)}">
    </div>
  `;

  new bootstrap.Modal(document.getElementById('propertyModal')).show();
}

function scheduleViewing(id) {
  const p = properties.find(x => x.id == id);
  Swal.fire({
    title: 'Schedule Viewing',
    html: `Property: <strong>${escapeHtml(p?.title || 'Unknown')}</strong><br>Location: ${escapeHtml(p?.location || '')}`,
    input: 'datetime-local',
    showCancelButton: true,
    confirmButtonText: 'Proceed to Payment (₦5,000)'
  }).then(result => {
    if (result.isConfirmed) {
      alert(`Viewing scheduled for property #${id} on ${result.value}`);
      // Integrate Paystack here later
    }
  });
}