<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = null;

if (!empty($_SESSION['user_id'])) {
    require_once __DIR__ . '/db.php';
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
}
?>
<header>
  <div class="site-title">AHA Clothing</div>
  <nav>
    <a href="/aha_clothing/index.php">Home</a>
    <a href="/aha_clothing/index.php#products">Products</a>
  </nav>

  <div class="account-area">
    <?php if ($user): ?>
      <div class="account-btn">
        <a href="/aha_clothing/profile.php" title="Open profile">
          <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
        </a>
        <a class="logout" href="/aha_clothing/logout.php">Logout</a>
      </div>
    <?php else: ?>
      <div class="account-btn">
        <a href="/aha_clothing/login.php">Login</a>
        <a href="/aha_clothing/signup.php">Sign Up</a>
      </div>
    <?php endif; ?>
  </div>
</header>
