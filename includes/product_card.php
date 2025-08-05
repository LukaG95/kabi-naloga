<?php
function renderProductCard($product) {
  ?>
  <article class="product-card">
    <img src="images/default.png" />
    <section class="card-info">
      <h1><?= $product['title'] ?></h1>
      <h2><?= $product['subtitle'] ?></h2>

      <div class="description">
        <?php foreach ($product['paragraphs'] as $description): ?>
          <p><?= $description ?></p>
        <?php endforeach; ?>
      </div>

      <a class="product-button" href="product.php?id=<?= $product['id'] ?>">+ VEČ O IZDELKU</a>
    </section>
  </article>
  <?php
}
?>