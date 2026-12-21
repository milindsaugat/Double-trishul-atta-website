<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — ADMIN PORTAL LOGIN
 * Authenticates against MySQL `admin_users` using bcrypt password verification.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';

// Already authenticated (and not explicitly signed out) -> Dashboard
if (!empty($_SESSION['admin_logged_in']) && !empty($_SESSION['admin_id']) && empty($_COOKIE['dt_admin_logged_out'])) {
    header('Location: index.php');
    exit;
}

$error_msg = '';
$info_msg = isset($_GET['logged_out']) ? 'You have been signed out safely.' : '';
$username_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_val = trim((string)($_POST['username'] ?? ''));
    $password_val = (string)($_POST['password'] ?? '');

    if ($username_val === '' || $password_val === '') {
        $error_msg = 'Please enter both your username (or email) and password.';
    } else {
        $user = db_fetch_one(
            "SELECT * FROM `admin_users` WHERE (`username` = :u OR `email` = :e) AND `status` = 'active' LIMIT 1",
            ['u' => $username_val, 'e' => $username_val]
        );

        if ($user && !empty($user['password_hash']) && password_verify($password_val, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_full_name'] = $user['full_name'];
            $_SESSION['admin_role'] = $user['role'];
            $_SESSION['admin_logged_in'] = true;

            // Clear logout cookie
            setcookie('dt_admin_logged_out', '', [
                'expires'  => time() - 3600,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);

            db_query("UPDATE `admin_users` SET `last_login` = NOW() WHERE `id` = :id", ['id' => (int)$user['id']]);

            header('Location: index.php');
            exit;
        } else {
            $error_msg = 'Invalid username or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Sign In — Double Trishul Foods</title>
  <link rel="icon" type="image/png" href="../assets/img/logo/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=Tiro+Devanagari+Hindi&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(155deg, #FAF5EB 0%, #FFFFFF 55%, #F5EFE3 100%);
      font-family: 'Inter', 'DM Sans', sans-serif;
      color: #2C221A;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
    }
    .dt-login-card {
      width: 100%;
      max-width: 440px;
      background: #FFFFFF;
      border: 1.5px dashed rgba(198, 154, 50, 0.58);
      border-radius: 24px;
      padding: 2.35rem 2.1rem;
      box-shadow: 0 22px 50px rgba(56, 42, 34, 0.09);
    }
    .dt-login-title {
      font-family: 'DM Sans', 'Inter', sans-serif;
      font-size: 1.5rem;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: #2C221A;
    }
    .dt-login-hindi {
      font-family: 'Tiro Devanagari Hindi', serif;
      color: #C51F2B;
      font-size: 0.95rem;
    }
    .form-control {
      border: 1.5px dashed rgba(198, 154, 50, 0.5);
      border-radius: 12px;
      padding: 0.7rem 0.95rem;
      font-size: 0.92rem;
    }
    .form-control:focus {
      border-color: #C51F2B;
      box-shadow: 0 0 0 3px rgba(197, 31, 43, 0.12);
    }
    .dt-login-btn {
      background-color: #C51F2B;
      border: none;
      color: #FFFFFF;
      border-radius: 999px;
      padding: 0.78rem 1.4rem;
      font-weight: 700;
      font-size: 0.94rem;
      box-shadow: 0 8px 20px rgba(197, 31, 43, 0.25);
      transition: background-color 180ms ease, transform 180ms ease;
    }
    .dt-login-btn:hover {
      background-color: #A11722;
      color: #FFFFFF;
      transform: translateY(-1px);
    }
  </style>
</head>
<body>
  <div class="dt-login-card">
    <div class="text-center mb-4">
      <div class="d-inline-flex align-items-center gap-2 mb-3">
        <img src="../assets/img/logo/logo.png" alt="Double Trishul" style="height: 54px; width: auto;">
        <img src="../assets/img/logo/logo-45y.png" alt="45 Years" style="height: 44px; width: auto;">
      </div>
      <h1 class="dt-login-title mb-1">Admin Operations Suite</h1>
      <div class="dt-login-hindi">डबल त्रिशूल फूड्स — प्रशासन पोर्टल</div>
    </div>

    <?php if ($info_msg !== ''): ?>
      <div class="alert alert-success small d-flex align-items-center gap-2 rounded-3 mb-3">
        <i class="ri-checkbox-circle-fill fs-5"></i>
        <span><?php echo htmlspecialchars($info_msg); ?></span>
      </div>
    <?php endif; ?>

    <?php if ($error_msg !== ''): ?>
      <div class="alert alert-danger small d-flex align-items-center gap-2 rounded-3 mb-3">
        <i class="ri-error-warning-fill fs-5"></i>
        <span><?php echo htmlspecialchars($error_msg); ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" novalidate>
      <div class="mb-3">
        <label class="form-label small fw-bold" for="loginUsername">Username or Email</label>
        <input type="text" class="form-control" id="loginUsername" name="username" value="<?php echo htmlspecialchars($username_val); ?>" placeholder="admin" required autofocus>
      </div>

      <div class="mb-4">
        <label class="form-label small fw-bold" for="loginPassword">Password</label>
        <div class="input-group">
          <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Enter your password" required>
          <button class="btn btn-outline-secondary" type="button" onclick="togglePass()" style="border: 1.5px dashed rgba(198,154,50,0.5); border-left: none; border-radius: 0 12px 12px 0;">
            <i class="ri-eye-line" id="loginPassEye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn dt-login-btn w-100 mb-3">
        <i class="ri-login-box-line me-1"></i> Sign In to Dashboard
      </button>

      <div class="text-center">
        <a href="../" class="small fw-semibold text-decoration-none" style="color: #826217;">
          <i class="ri-arrow-left-line"></i> Back to Live Website
        </a>
      </div>
    </form>
  </div>

  <script>
    function togglePass() {
      const inp = document.getElementById('loginPassword');
      const eye = document.getElementById('loginPassEye');
      const isPwd = inp.type === 'password';
      inp.type = isPwd ? 'text' : 'password';
      eye.className = isPwd ? 'ri-eye-off-line' : 'ri-eye-line';
    }
  </script>
</body>
</html>
