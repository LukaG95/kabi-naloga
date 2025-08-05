<?php
require_once 'data/products.php';
require_once 'includes/htmlHeader.php';
require_once 'includes/htmlFooter.php';
require_once 'includes/header.php';
require_once 'includes/product_detail.php'; 

$id = $_GET['id'] ?? null;
$product = null;
foreach ($products as $p) {
  if ($p['id'] == $id) {
    $product = $p;
    break;
  }
}

renderHTMLHeader('Izdelek');
renderHeader();

if (!$id || !$product)
  echo '<p style="color: red; font-weight: bold;">Izdelek ne obstaja.</p>';
else
  renderProductDetail($product);
?>

<?php
renderHTMLFooter();