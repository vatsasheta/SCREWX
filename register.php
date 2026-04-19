<?php
require_once 'includes/auth.php';
require_once 'includes/db.php';
redirect_if_logged_in();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = $_POST['password']      ?? '';
    $confirm  = $_POST['confirm']       ?? '';

    if (!$username || !$email || !$password || !$confirm) {
        $error = 'Please fill in all fields.';
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $error = 'Username must be 3–30 characters long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'That username or email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins  = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $ins->bind_param("sss", $username, $email, $hash);
            if ($ins->execute()) {
                // Auto-login after register
                $uid = $ins->insert_id;
                $_SESSION['user_id']  = $uid;
                $_SESSION['username'] = $username;
                $_SESSION['email']    = $email;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Something went wrong. Please try again.';
            }
            $ins->close();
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
  <title>Sign Up — ScrewX</title>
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
    <li><a href="login.php" class="btn-outline">Log In</a></li>
  </ul>
</nav>

<div class="auth-page">
  <div class="auth-box">

    <div class="auth-logo">
      <span class="logo-box">SX</span>
      <span class="logo-text">ScrewX</span>
    </div>

    <h2>Create Account</h2>
    <p class="sub">Join ScrewX and start playing. It's free.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username"
          placeholder="Pick a username"
          value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
          autocomplete="username" required/>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
          placeholder="you@example.com"
          value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
          autocomplete="email" required/>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
          placeholder="At least 6 characters"
          autocomplete="new-password" required/>
      </div>
      <div class="form-group">
        <label for="confirm">Confirm Password</label>
        <input type="password" id="confirm" name="confirm"
          placeholder="Repeat your password"
          autocomplete="new-password" required/>
      </div>
      <button type="submit" class="btn-submit">Create Account →</button>
    </form>

    <div class="auth-link">
      Already have an account? <a href="login.php">Log in</a>
    </div>

  </div>
</div>

</body>
</html>
