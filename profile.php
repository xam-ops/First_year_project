<?php
// profile.php
session_start();
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/includes/db.php';

$stmt = $pdo->prepare("SELECT id, first_name, last_name, phone, email, address, zip_code FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user) {
    header('Location: logout.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Profile - Aesthetic</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include __DIR__ . '/includes/header.php'; ?>

  <main>
    <section class="form-box">
      <h2>Your profile</h2>
      <form method="post" action="profile_update.php">
        <div class="row">
          <div>
            <label>First name</label>
            <input name="first_name" value="<?php echo htmlspecialchars($user['first_name']); ?>" required />
          </div>
          <div>
            <label>Last name</label>
            <input name="last_name" value="<?php echo htmlspecialchars($user['last_name']); ?>" required />
          </div>
        </div>

        <label>Phone</label>
        <input name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" />

        <label>Email (cannot change)</label>
        <input value="<?php echo htmlspecialchars($user['email']); ?>" disabled />

        <label>Address</label>
        <input name="address" value="<?php echo htmlspecialchars($user['address']); ?>" />

        <label>Zip code</label>
        <input name="zip_code" value="<?php echo htmlspecialchars($user['zip_code']); ?>" />

        <label>New password (leave blank to keep)</label>
        <input name="password" type="password" />

        <button class="btn" type="submit">Save profile</button>
      </form>
    </section>
  </main>

<script src="js/main.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

</body>
</html>
