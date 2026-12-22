<?php
require_once __DIR__ . '/config/app.php';
redirectIfLoggedIn();

$errors = [];
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $errors[] = 'Invalid email or password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, full_name, email, password_hash FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $returnTo = $_POST['return_to'] ?? '';
            if ($returnTo && str_starts_with($returnTo, '/')) {
                redirect('http://' . $_SERVER['HTTP_HOST'] . $returnTo);
            }
            redirect(BASE_URL . '/index.php');
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}
$returnTo = $_GET['return_to'] ?? '';
$pageTitle = 'Login – CookMate';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/includes/head.php'; ?>
<body style="background: var(--bg)">
<?php include __DIR__ . '/includes/navbar.php'; ?>
<main class="d-flex align-items-center justify-content-center" style="min-height:calc(100vh - var(--navbar-height))">
  <div class="auth-card animate-fade-up">
    <div class="auth-logo">
      <img src="<?= BASE_URL ?>/assets/images/logo.svg?v=3" alt="CookMate" height="44" class="mb-2">
      <p class="text-muted small mt-1">Welcome back! Please log in.</p>
    </div>
    <?php if ($errors): ?>
      <div class="alert alert-danger alert-dismissible">
        <?php foreach ($errors as $e) echo '<p class="mb-0">'.htmlspecialchars($e).'</p>'; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    <form method="POST" id="loginForm" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
          <span class="input-group-text border-end-0"><i class="bi bi-envelope" style="color:var(--sage-dark)"></i></span>
          <input type="email" class="form-control border-start-0" id="email" name="email"
                 value="<?= isset($_POST['email']) ? e($_POST['email']) : '' ?>"
                 required placeholder="you@example.com" autocomplete="email">
        </div>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <span class="input-group-text border-end-0"><i class="bi bi-lock" style="color:var(--sage-dark)"></i></span>
          <input type="password" class="form-control border-start-0" id="password" name="password"
                 required placeholder="Your password" autocomplete="current-password">
          <button type="button" class="btn btn-outline-secondary border-start-0" id="togglePwd" tabindex="-1">
            <i class="bi bi-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100 py-2">
        <i class="bi bi-box-arrow-in-right me-2"></i> Login
      </button>
    </form>
    <hr class="my-3">
    <p class="text-center text-muted small">Don't have an account? <a href="<?= BASE_URL ?>/register.php" style="color:var(--sage-dark);font-weight:700">Register</a></p>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Client-side validation
document.getElementById('loginForm').addEventListener('submit', function(e) {
  const email = document.getElementById('email').value.trim();
  const pwd = document.getElementById('password').value;
  if (!email || !pwd) { e.preventDefault(); alert('Please fill in all fields.'); }
});
// Toggle password visibility
document.getElementById('togglePwd').addEventListener('click', function() {
  const pwd = document.getElementById('password');
  const icon = document.getElementById('eyeIcon');
  if (pwd.type === 'password') { pwd.type = 'text'; icon.className = 'bi bi-eye-slash'; }
  else { pwd.type = 'password'; icon.className = 'bi bi-eye'; }
});
</script>
</body>
</html>
