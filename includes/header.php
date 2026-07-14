<!-- Header -->
<header class="w-full bg-white shadow-sm sticky top-0 z-50">
  <div class="max-w-[1440px] mx-auto px-6 lg:px-[123px] py-4 flex items-center justify-between">
    <img 
      src="assets/images/logo.png" 
      alt="Sanyog Finlease Logo" 
      style="height: 60px;" 
      class="object-contain"
    />
    
    <!-- Desktop Nav -->
    <nav class="desktop-nav items-center gap-8 font-['Hanken_Grotesk'] text-sm text-black">
      <a href="#home" class="nav-link-blue transition-colors">Home</a>
      <a href="#about" class="nav-link-blue transition-colors">About Us</a>
      <a href="#products" class="nav-link-blue transition-colors">Products</a>
      <a href="#calculator" class="nav-link-blue transition-colors">EMI Calculator</a>
      <a href="#contact" class="nav-link-blue transition-colors">Contact Us</a>
    </nav>

    <!-- Desktop Apply Now Button -->
    <button class="desktop-apply-btn btn-blue px-6 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all font-['Hanken_Grotesk']">
      Apply Now
    </button>

    <!-- Mobile Hamburger Button -->
    <button id="mobile-menu-btn" class="hamburger-btn" aria-label="Toggle menu" onclick="toggleMobileMenu()">
      <span id="hamburger-line-1" class="hamburger-line"></span>
      <span id="hamburger-line-2" class="hamburger-line"></span>
      <span id="hamburger-line-3" class="hamburger-line"></span>
    </button>
  </div>

  <!-- Mobile Nav Menu -->
  <div id="mobile-menu" class="mobile-menu">
    <nav class="flex flex-col font-['Hanken_Grotesk'] text-base text-black">
      <a href="#home" class="mobile-nav-link" onclick="closeMobileMenu()">Home</a>
      <a href="#about" class="mobile-nav-link" onclick="closeMobileMenu()">About Us</a>
      <a href="#products" class="mobile-nav-link" onclick="closeMobileMenu()">Products</a>
      <a href="#calculator" class="mobile-nav-link" onclick="closeMobileMenu()">EMI Calculator</a>
      <a href="#contact" class="mobile-nav-link" onclick="closeMobileMenu()">Contact Us</a>
      <div class="px-6 py-4">
        <button class="w-full btn-blue px-6 py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all font-['Hanken_Grotesk'] font-medium">
          Apply Now
        </button>
      </div>
    </nav>
  </div>
</header>

<script>
  function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const btn = document.getElementById('mobile-menu-btn');
    menu.classList.toggle('open');
    btn.classList.toggle('active');
  }

  function closeMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    const btn = document.getElementById('mobile-menu-btn');
    menu.classList.remove('open');
    btn.classList.remove('active');
  }

  // Close mobile menu when clicking outside
  document.addEventListener('click', function(e) {
    const menu = document.getElementById('mobile-menu');
    const btn = document.getElementById('mobile-menu-btn');
    if (!menu.contains(e.target) && !btn.contains(e.target) && menu.classList.contains('open')) {
      closeMobileMenu();
    }
  });
</script>
