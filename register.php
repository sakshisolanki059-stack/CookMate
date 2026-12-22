<?php
require_once __DIR__ . '/config/app.php';
redirectIfLoggedIn();

$errors = [];
$formData = ['full_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $formData = ['full_name' => $fullName, 'email' => $email];

    if (strlen($fullName) < 2 || strlen($fullName) > 100) $errors[] = 'Full name must be between 2 and 100 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($password) < 8) $errors[] = 'Password must be at least 8 characters.';
    if (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) $errors[] = 'Password must contain at least one letter and one number.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $db = getDB();
        $exists = $db->prepare("SELECT id FROM users WHERE email = ?");
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$fullName, $email, $hash]);
            setFlash('success', 'Account created! Please log in.');
            redirect(BASE_URL . '/login.php');
        }
    }
}
$pageTitle = 'Register – CookMate';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/includes/head.php'; ?>
<body style="background:var(--bg)">
<?php include __DIR__ . '/includes/navbar.php'; ?>
<main class="d-flex align-items-center justify-content-center py-4" style="min-height:calc(100vh - var(--navbar-height))">
  <div class="auth-card animate-fade-up">
    <div class="auth-logo">
      <img src="<?= BASE_URL ?>/assets/images/logo.svg?v=3" alt="CookMate" height="44" class="mb-2">
      <p class="text-muted small mt-1">Create your free account</p>
    </div>
    <?php if ($errors): ?>
      <div class="alert alert-danger alert-dismissible">
        <?php foreach ($errors as $err) echo '<p class="mb-0">'.e($err).'</p>'; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    <form method="POST" id="regForm" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <div class="mb-3">
        <label for="full_name" class="form-label">Full Name</label>
        <div class="input-group">
          <span class="input-group-text border-end-0"><i class="bi bi-person" style="color:var(--sage-dark)"></i></span>
          <input type="text" class="form-control border-start-0" id="full_name" name="full_name"
                 value="<?= e($formData['full_name']) ?>" required minlength="2" maxlength="100"
                 placeholder="Your full name" autocomplete="name">
        </div>
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
          <span class="input-group-text border-end-0"><i class="bi bi-envelope" style="color:var(--sage-dark)"></i></span>
          <input type="email" class="form-control border-start-0" id="email" name="email"
                 value="<?= e($formData['email']) ?>" required placeholder="you@example.com" autocomplete="email">
        </div>
      </div>
      <div class="mb-3">
        <label for="password" class="form-label">Password <small class="text-muted fw-normal">(min 8 chars, 1 letter, 1 number)</small></label>
        <div class="input-group">
          <span class="input-group-text border-end-0"><i class="bi bi-lock" style="color:var(--sage-dark)"></i></span>
          <input type="password" class="form-control border-start-0" id="password" name="password"
                 required minlength="8" placeholder="Choose a strong password" autocomplete="new-password">
          <button type="button" class="btn btn-outline-secondary border-start-0" onclick="togglePwd('password','eye1')" tabindex="-1">
            <i class="bi bi-eye" id="eye1"></i>
          </button>
        </div>
        <div id="pwdStrength" class="mt-1 small"></div>
      </div>
      <div class="mb-4">
        <label for="confirm_password" class="form-label">Confirm Password</label>
        <div class="input-group">
          <span class="input-group-text border-end-0"><i class="bi bi-lock-fill" style="color:var(--sage-dark)"></i></span>
          <input type="password" class="form-control border-start-0" id="confirm_password" name="confirm_password"
                 required placeholder="Repeat your password" autocomplete="new-password">
          <button type="button" class="btn btn-outline-secondary border-start-0" onclick="togglePwd('confirm_password','eye2')" tabindex="-1">
            <i class="bi bi-eye" id="eye2"></i>
          </button>
        </div>
        <div id="matchMsg" class="mt-1 small"></div>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2">
        <i class="bi bi-person-plus me-2"></i> Create Account
      </button>
    </form>
    <hr class="my-3">
    <p class="text-center text-muted small">Already have an account? <a href="<?= BASE_URL ?>/login.php" style="color:var(--sage-dark);font-weight:700">Login</a></p>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd(inputId, iconId) {
  const inp = document.getElementById(inputId);
  const ico = document.getElementById(iconId);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  ico.className = inp.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
// Real-time password strength
document.getElementById('password').addEventListener('input', function() {
  const v = this.value;
  const el = document.getElementById('pwdStrength');
  if (!v) { el.textContent=''; return; }
  let score = 0;
  if (v.length >= 8) score++;
  if (/[A-Z]/.test(v)) score++;
  if (/[0-9]/.test(v)) score++;
  if (/[^A-Za-z0-9]/.test(v)) score++;
  const labels = ['','Weak','Fair','Good','Strong'];
  const colors = ['','#dc3545','#fd7e14','#ffc107','#198754'];
  el.innerHTML = `<span style="color:${colors[score]}">Password strength: <strong>${labels[score]||''}</strong></span>`;
});
// Match check
document.getElementById('confirm_password').addEventListener('input', function() {
  const p = document.getElementById('password').value;
  const el = document.getElementById('matchMsg');
  el.innerHTML = this.value === p ? '<span class="text-success"><i class="bi bi-check-circle"></i> Passwords match</span>' : '<span class="text-danger"><i class="bi bi-x-circle"></i> Passwords do not match</span>';
});
// Client-side submit guard
document.getElementById('regForm').addEventListener('submit', function(e) {
  const p = document.getElementById('password').value;
  const c = document.getElementById('confirm_password').value;
  if (p !== c) { e.preventDefault(); alert('Passwords do not match.'); return; }
  if (!/[A-Za-z]/.test(p) || !/[0-9]/.test(p)) { e.preventDefault(); alert('Password must contain at least one letter and one number.'); }
});
</script>
</body>
</html>
