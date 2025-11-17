<nav class="navbar navbar-expand-lg navbar-dark glass-nav py-3 fixed-top">
  <div class="container">

    <a class="navbar-brand brand-font fs-3 text-uppercase" href="#">
      REEL<span class="text-gold">TONY</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-center" id="mainNav">
      <ul class="navbar-nav gap-4">
            <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="#portfolio">Portfolio</a></li>
            <li class="nav-item"><a class="nav-link" href="#stories">Stories</a></li>
            <li class="nav-item"><a class="nav-link" href="#testimonials">Testimonials</a></li>
            <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>

    <a href="#contact" class="btn btn-gold d-none d-lg-block px-4 py-2">Book Now</a>

  </div>
    <!-- Scroll Progress Bar -->
<div id="scroll-progress"></div>

</nav>

<style>
    /* === Scroll Progress Bar === */
/* === Scroll Progress Bar (Gold Cinematic) === */
#scroll-progress {
  position: fixed;
  top: 0;
  left: 0;
  height: 4px;
  width: 0%;
  background: linear-gradient(90deg, #d4af37, #f7e27c);
  box-shadow: 0 0 12px rgba(212, 175, 55, 0.75),
              0 0 24px rgba(212, 175, 55, 0.4);
  z-index: 1050;
  transition: width 0.15s ease-out;
  border-radius: 0 6px 6px 0;
}

#scroll-progress {
  opacity: 0;
  transition: width 0.2s ease, opacity 0.4s ease;
}
#scroll-progress.active {
  opacity: 1;
}

</style>

<script>
  const scrollProgress = document.getElementById("scroll-progress");

  window.addEventListener("scroll", () => {
    const scrollTop = window.scrollY;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const progress = (scrollTop / docHeight) * 100;
    scrollProgress.style.width = progress + "%";
  });
</script>

<script>
  let scrollTimeout;
  window.addEventListener("scroll", () => {
    scrollProgress.classList.add("active");

    clearTimeout(scrollTimeout);
    scrollTimeout = setTimeout(() => {
      scrollProgress.classList.remove("active");
    }, 600);
  });
</script>
