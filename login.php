<?php
session_start();
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/functions/helper.php';

if (isLoggedIn()) redirect('/japan_surplus/index.php');

$pageTitle = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!$username || !$password) {
        $error = 'Please enter username and password.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && $password === $user['password']) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role']     = $user['role'];

            if ($user['role'] === 'admin') {
                redirect('/japan_surplus/admin/dashboard.php');
            } else {
                redirect('/japan_surplus/index.php');
            }
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<div style="min-height:100vh; background:linear-gradient(135deg, var(--darkbrown) 0%, var(--crimson) 100%);
            display:flex; align-items:center; justify-content:center; padding:1.5rem;">

    <div style="background:white; border-radius:14px; padding:2.5rem; width:100%; max-width:400px;
                box-shadow:0 8px 32px rgba(51,29,29,0.35);">

        <div class="text-center mb-4">
            <div style="font-size:3rem;">🇯🇵</div>
            <h2 style="color:var(--darkbrown); font-weight:700; margin-bottom:0.2rem;">Japan Surplus</h2>
            <p style="color:var(--tan); font-size:0.9rem; margin:0;">Admin & Staff Login</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger auto-dismiss mb-3" style="font-size:0.9rem;"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control"
                       placeholder="Enter username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Enter password" required>
            </div>
            <button type="submit" class="btn btn-primary-surplus w-100 btn-lg">
                Login <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="/japan_surplus/index.php" style="color:var(--tan); font-size:0.85rem;">
                ← Back to Store
            </a>
        </div>

        <div class="text-center mt-3 p-2 rounded" style="background:var(--cream); font-size:0.8rem; color:var(--text-mid);">
            <strong></strong>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/japan_surplus/assets/js/app.js"></script>
</body>
</html>
