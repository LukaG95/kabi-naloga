<?php
function renderHTMLHeader(string $title = 'Moja stran'): void {
  ?>
  <!DOCTYPE html>
  <html lang="sl">
  <head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="icon" type="image/png" href="/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  </head>
  <script>
    function toggleMobileMenu() {
      const nav = document.getElementById("mobileNav");
      const burger = document.querySelector(".hamburger");

      nav.classList.toggle("open");
      burger.classList.toggle("open");
      document.body.classList.toggle('menu-open');
    }
  </script>
  <body>
  <?php
}
