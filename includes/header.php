<?php
function renderHeader(){
  ?>
  <header>
    <a href="/">
      <img src="/images/logo.png" alt="Logo" />
    </a>

    <!-- Desktop Nav -->
    <nav class="main-nav">
      <ul class="nav-links">
      <div class="hamburger" onclick="toggleMobileMenu()">
        <span></span>
        <span></span>
        <span></span>
      </div>
        <li><a href="/"><i class="fa-solid fa-house"></i> <span class="nav-inner">Domov</span></a></li>
        <li><a href="/"><span class="nav-inner">O nas</span></a></li>
        <li><a href="/"><span class="nav-inner">Kontakt</span></a></li>
        <li><a href="/"><span class="nav-inner">Pišite nam</span></a></li>
        <li class="active"><a href="/products"><span class="nav-inner">IZDELKI</span></a></li>
      </ul>

    </nav>
  
    <!-- Mobile Nav -->
    <div class="mobile-nav" id="mobileNav">
      <ul>
        <li><a href="/"><i class="fa-solid fa-house"></i> Domov</a></li>
        <li><a href="/">O nas</a></li>
        <li><a href="/">Kontakt</a></li>
        <li><a href="/">Pišite nam</a></li>
        <li><a href="/products">IZDELKI</a></li>
      </ul>
    </div>
  </header>
<?php
}
?>
