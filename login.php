<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
redirect_if_logged_in();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login']    ?? '');
    $password = $_POST['password']      ?? '';

    if (!$login || !$password) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare(
            "SELECT id, username, email, password FROM users WHERE username = ? OR email = ? LIMIT 1"
        );
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email']    = $user['email'];
                $redirect = $_GET['redirect'] ?? 'dashboard.php';
                header("Location: " . $redirect);
                exit();
            } else {
                $error = 'Incorrect password. Please try again.';
            }
        } else {
            $error = 'No account found with that username or email.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Log In — ScrewX</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

<nav class="navbar">
  <a href="index.php" class="logo">
    <span class="logo-box">SX</span>
    <span class="logo-text">ScrewX</span>
  </a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="register.php" class="btn-white">Sign Up</a></li>
  </ul>
</nav>

<div class="auth-page">
  <div class="auth-box">

    <div class="auth-logo">
      <span class="logo-box">SX</span>
      <span class="logo-text">ScrewX</span>
    </div>

    <h2>Welcome Back</h2>
    <p class="sub">Log in to your ScrewX account.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['registered'])): ?>
      <div class="alert alert-success">Account created! Please log in.</div>
    <?php endif; ?>

    <form method="POST" action="login.php<?= isset($_GET['redirect']) ? '?redirect='.urlencode($_GET['redirect']) : '' ?>">
      <div class="form-group">
        <label for="login">Username or Email</label>
        <input type="text" id="login" name="login"
          placeholder="username or email"
          value="<?= htmlspecialchars($_POST['login'] ?? '') ?>"
          autocomplete="username" required/>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
          placeholder="Your password"
          autocomplete="current-password" required/>
      </div>
      <button type="submit" class="btn-submit">Log In →</button>
    </form>

    <div class="auth-link">
      Don't have an account? <a href="register.php">Sign up free</a>
    </div>

  </div>
</div>

</body>
</html>
