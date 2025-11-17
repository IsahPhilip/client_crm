<?php
  $role = $_SESSION['role'] ?? 'guest';
?>

<!-- WhatsApp Float Button (Client & Agent) -->
<?php if (in_array($role, ['client', 'agent'])): ?>
<a href="https://wa.me/2348012345678?text=Hi,%20I%20have%20a%20question%20about%20a%20property" 
   target="_blank" 
   class="whatsapp-float btn btn-success btn-lg rounded-circle shadow-lg d-flex align-items-center justify-content-center"
   style="position:fixed;bottom:20px;right:20px;z-index:1000;width:60px;height:60px;">
  <i class="bi bi-whatsapp fs-3"></i>
</a>
<?php endif; ?>

<!-- Footer -->
<footer class="bg-dark text-white py-5 mt-5">
  <div class="container">
    <div class="row">
      <div class="col-md-4 mb-4">
        <h5 class="fw-bold"><i class="bi bi-house-door-fill text-success"></i> House Unlimited</h5>
        <p class="small text-muted">
          Nigeria's premier real estate platform for luxury homes, land, and commercial properties.
        </p>
        <div class="d-flex gap-2">
          <a href="#" class="First text-white"><i class="bi bi-facebook fs-5"></i></a>
          <a href="#" class="text-white"><i class="bi bi-instagram fs-5"></i></a>
          <a href="#" class="text-white"><i class="bi bi-twitter fs-5"></i></a>
          <a href="#" class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
        </div>
      </div>

      <div class="col-md-2 mb-4">
        <h6 class="fw-semibold">Explore</h6>
        <ul class="list-unstyled small">
          <li><a href="#" class="text-muted text-decoration-none">Properties</a></li>
          <li><a href="#" class="text-muted text-decoration-none">Agents</a></li>
          <li><a href="#" class="text-muted text-decoration-none">Blog</a></li>
          <li><a href="#" class="text-muted text-decoration-none">FAQs</a></li>
        </ul>
      </div>

      <div class="col-md-2 mb-4">
        <h6 class="fw-semibold">Company</h6>
        <ul class="list-unstyled small">
          <li><a href="#" class="text-muted text-decoration-none">About Us</a></li>
          <li><a href="#" class="text-muted text-decoration-none">Contact</a></li>
          <li><a href="#" class="text-muted text-decoration-none">Careers</a></li>
          <li><a href="#" class="text-muted text-decoration-none">Privacy</a></li>
        </ul>
      </div>

      <div class="col-md-4 mb-4">
        <h6 class="fw-semibold">Contact Info</h6>
        <p class="small text-muted">
          <i class="bi bi-geo-alt"></i> 123 Lekki Phase 1, Lagos<br>
          <i class="bi bi-phone"></i> +234 801 234 5678<br>
          <i class="bi bi-envelope"></i> hello@houseunlimited.ng
        </p>
      </div>
    </div>

    <hr class="my-4">

    <div class="text-center small">
      © <?= date('Y') ?> House Unlimited and Land Services Nigeria. All rights reserved.
      <br>
      <a href="#" class="text-muted text-decoration-none">Terms</a> • 
      <a href="#" class="text-muted text-decoration-none">Privacy</a>
    </div>
  </div>
</footer>