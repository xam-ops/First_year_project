<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Sign Up - AHA Clothing</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<main>
  <section class="form-box">
    <h2>Create account</h2>
    <form id="signupForm" method="post" action="register.php">
      <div class="row">
        <div>
          <label>First name</label>
          <input name="first_name" required />
        </div>
        <div>
          <label>Last name</label>
          <input name="last_name" required />
        </div>
      </div>

      <label>Phone</label>
      <input name="phone" />

      <label>Email</label>
      <input name="email" type="email" required />

      <label>Password</label>
      <input name="password" type="password" required />

      <label>Address</label>
      <input name="address" />

      <label>Zip code</label>
      <input name="zip_code" />

      <button class="btn" type="submit">Sign up</button>
    </form>
    <p class="muted">Already have one? <a href="login.php">Login</a></p>
  </section>
</main>

<script src="js/main.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

</body>
</html>
