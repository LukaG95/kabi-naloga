<?php
function renderProductDetail($product) {
  ?>
  <main class="product-detail">
    <img src="/images/default.png" alt="Slika izdelka" />
    <div class="card-info" style="padding: 0px">
      <h1><?= $product['title'] ?></h1>
      <h2><?= $product['subtitle'] ?></h2>
     <div class="description">
        <?php foreach ($product['paragraphs'] as $description): ?>
          <p><?= $description ?></p>
        <?php endforeach; ?>
      </div>
      <a class="product-button" href="/products.php">< NAZAJ NA SEZNAM</a>
    </div>
  </main>
  <?php
}
?>
