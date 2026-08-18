<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>AHA Clothing - Home</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<?php include_once __DIR__ . '/includes/header.php'; ?>

<main>
  <section class="hero">
    <h1>Welcome to AHA Clothing</h1>
    <p>Beautiful, minimal e-commerce experience.</p>
  </section>

  <section id="products" class="products">
    <h2>Featured</h2>
    <div class="product-grid">
      <article class="product">
        <img src="https://via.placeholder.com/400x300" alt="Sample"/>
        <h3>Product One</h3>
        <p class="price">$24.00</p>
        <button class="btn">Add to cart</button>
      </article>

      <article class="product">
        <img src="https://via.placeholder.com/400x300" alt="Sample"/>
        <h3>Product Two</h3>
        <p class="price">$45.00</p>
        <button class="btn">Add to cart</button>
      </article>
    </div>
  </section>
</main>

<script src="js/main.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>

</body>
</html>
