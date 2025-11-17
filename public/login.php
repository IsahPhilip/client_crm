<?php
// public/login.php
session_start();
require_once '../src/config/database.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    $redirect = $_SESSION['role'] === 'agent' ? 'agent.php' : ($_SESSION['role'] === 'admin' ? 'admin.php' : 'index.php');
    header("Location: $redirect");
    exit;
}

// Handle magic link token
if (isset($_GET['token'])) {
    $token = trim($_GET['token']);
    $stmt = $pdo->prepare("SELECT id, name, email, role, photo FROM users WHERE magic_token = ? AND token_expires > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        // Log user in
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['photo'] = $user['photo'] ?? 'assets/img/avatar.jpg';

        // Clear token
        $pdo->prepare("UPDATE users SET magic_token = NULL, token_expires = NULL WHERE id = ?")->execute([$user['id']]);

        $redirect = $user['role'] === 'agent' ? 'agent.php' : ($user['role'] === 'admin' ? 'admin.php' : 'index.php');
        header("Location: $redirect");
        exit;
    } else {
        $error = "Invalid or expired login link.";
    }
}

<?php if (isset($_GET['logout'])): ?>
  <div class="alert alert-success d-flex align-items-center mb-4" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    <div>You have been logged out successfully.</div>
  </div>
<?php endif; ?>
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="description" content="Login to House Unlimited - Premium Real Estate in Nigeria" />
  <title>Login | House Unlimited</title>

  <!-- Favicon -->
  <link rel="icon" href="assets/img/favicon.png" type="image/x-icon">

  <!-- Bootstrap 5 + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
  <link href="assets/css/style.css" rel="stylesheet"/>
</head>
<body class="bg-gradient" style="background: linear-gradient(135deg, #1e40af, #3b82f6); min-height: 100vh; display: flex; align-items: center;">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5 col-xl-4">

      <!-- Login Card -->
      <div class="card shadow-lg border-0 rounded-4 overflow-hidden" data-aos="fade-up">
        <div class="card-header bg-primary text-white text-center py-4">
          <h1 class="h3 fw-bold mb-0">
            <i class="bi bi-house-door-fill me-2"></i>House Unlimited
          </h1>
          <p class="mb-0 mt-2 small">Login with your email</p>
        </div>

        <div class="card-body p-4 p-md-5">

          <?php if (isset($error)): ?>
            <div class="alert alert-danger d-flex align-items-center" role="alert">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <div><?= htmlspecialchars($error) ?></div>
            </div>
          <?php endif; ?>

          <?php if (isset($_GET['sent'])): ?>
            <div class="alert alert-success d-flex align-items-center" role="alert">
              <i class="bi bi-check-circle-fill me-2"></i>
              <div>Magic link sent! Check your email.</div>
            </div>
          <?php endif; ?>

          <form id="magic-login-form">
            <div class="mb-4">
              <label for="email" class="form-label fw-semibold">Email Address</label>
              <div class="input-group">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-envelope"></i>
                </span>
                <input 
                  type="email" 
                  class="form-control border-start-0 ps-0" 
                  id="email" 
                  name="email" 
                  placeholder="you@example.com" 
                  required 
                  autocomplete="email"
                >
              </div>
            </div>

            <button 
              type="submit" 
              class="btn btn-primary w-100 py-3 fw-semibold text-uppercase rounded-pill shadow-sm"
              id="send-link-btn"
            >
              <span class="spinner-border spinner-border-sm d-none" role="status" id="loading-spinner"></span>
              Send Magic Link
            </button>
          </form>

          <div class="mt-4 text-center">
            <small class="text-muted">
              No password needed. We'll email you a secure login link.
            </small>
          </div>
        </div>

        <div class="card-footer bg-light text-center py-4">
          <p class="mb-0 small text-muted">
            Don't have an account? 
            <a href="#" class="text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#registerModal">
              Register here
            </a>
          </p>
        </div>
      </div>

      <!-- Footer Note -->
      <div class="text-center mt-4 text-white small">
        © <?= date('Y') ?> House Unlimited and Land Services Nigeria
      </div>
    </div>
  </div>
</div>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header border-0">
        <h5 class="modal-title">Quick Register</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="quick-register-form">
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" class="form-control" name="name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone (Optional)</label>
            <input type="text" class="form-control" name="phone">
          </div>
          <div class="mb-3">
            <label class="form-label">I am a...</label>
            <select class="form-select" name="role">
              <option value="client">Buyer / Renter</option>
              <option value="agent">Real Estate Agent</option>
            </select>
          </div>
        </div>
        <div class="modal-footer border-0">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Register & Login</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ duration: 800, once: true });

// Magic Link Form
document.getElementById('magic-login-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const btn = document.getElementById('send-link-btn');
  const spinner = document.getElementById('loading-spinner');
  const email = document.getElementById('email').value.trim();

  btn.disabled = true;
  spinner.classList.remove('d-none');

  try {
    const res = await fetch('../src/auth/magic-link.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `email=${encodeURIComponent(email)}`
    });

    // Check if response is valid
    const text = await res.text();
    let data;
    try {
      data = JSON.parse(text);
    } catch (parseErr) {
      console.error('Invalid JSON:', text);
      throw new Error('Server error. Please try again.');
    }

    if (res.ok && data.success) {
      window.location.href = 'login.php?sent=1';
    } else {
      alert(data.error || 'Failed to send link');
    }
  } catch (err) {
    console.error(err);
    alert('Network error. Please check your connection.');
  } finally {
    btn.disabled = false;
    spinner.classList.add('d-none');
  }
});

// Quick Register
document.getElementById('quick-register-form').addEventListener('submit', async (e) => {
  e.preventDefault();
  const formData = new FormData(e.target);

  try {
    const res = await fetch('../src/auth/magic-link.php', {
      method: 'POST',
      body: new URLSearchParams(formData)
    });

    const text = await res.text();
    let data;
    try {
      data = JSON.parse(text);
    } catch {
      console.error('Invalid JSON:', text);
      throw new Error('Server error');
    }

    if (res.ok && data.success) {
      bootstrap.Modal.getInstance(document.getElementById('registerModal')).hide();
      window.location.href = 'login.php?sent=1';
    } else {
      alert(data.error || 'Registration failed');
    }
  } catch (err) {
    alert('Network error');
  }
});
</script>

</body>
</html>