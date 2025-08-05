<?php
require_once 'data/products.php';
require_once 'includes/header.php';
require_once 'includes/product_card.php';
require_once 'includes/htmlHeader.php';
require_once 'includes/htmlFooter.php';

renderHTMLHeader('Seznam izdelkov');
renderHeader();

echo '<section class="products-container">';
  foreach ($products as $product) {
    renderProductCard($product);
  }
echo '</section>';

renderHTMLFooter();
