<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - AHA Clothing</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main>
  <section class="form-box">
    <h2>Login</h2>
    <form id="loginForm" method="post" action="authenticate.php">
      <label>Email</label>
      <input name="email" type="email" required />

      <label>Password</label>
      <input name="password" type="password" required />

      <button class="btn" type="submit">Login</button>
    </form>
    <p class="muted">Don't have an account? <a href="signup.php">Sign up</a></p>
  </section>
</main>

<script src="js/main.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

</body>
</html>
