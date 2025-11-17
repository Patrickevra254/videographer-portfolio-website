{{-- <section id="portfolio" class="py-5">
  <div class="container" data-aos="fade-up">

    <div class="text-center mb-5">
      <h2 class="mb-3">Portfolio</h2>
      <p class="text-gold text-muted">Selected works that showcase our visual storytelling.</p>
    </div>

    <div class="row g-4">

      <!-- Portfolio Item -->
      <div class="col-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-sm">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" class="img-fluid" alt="">
          <div class="portfolio-overlay d-flex align-items-center justify-content-center">
            <span class="text-gold fw-bold">View Project</span>
          </div>
        </div>
      </div>

      <!-- Duplicate this block to add more -->
      <div class="col-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-sm">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" class="img-fluid" alt="">
          <div class="portfolio-overlay d-flex align-items-center justify-content-center">
            <span class="text-gold fw-bold">View Project</span>
          </div>
        </div>
      </div>

      <div class="col-6 col-lg-4">
        <div class="portfolio-item position-relative overflow-hidden rounded-4 shadow-sm">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" class="img-fluid" alt="">
          <div class="portfolio-overlay d-flex align-items-center justify-content-center">
            <span class="text-gold fw-bold">View Project</span>
          </div>
        </div>
      </div>

    </div>

  </div>
</section> --}}

{{-- <style>
    .portfolio-item img {
  transition: 0.4s ease-out;
}

.portfolio-item:hover img {
  transform: scale(1.1);
}

.portfolio-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.55);
  opacity: 0;
  transition: 0.3s ease-in-out;
}

.portfolio-item:hover .portfolio-overlay {
  opacity: 1;
}
</style> --}}


<section id="portfolio" class="py-5">
  <div class="container" data-aos="fade-up">

     <div class="text-center mb-5">
      <h2 class="fw-bold mb-2 display-5 hero-title"><span id="myPortfolio" class="fw-bold display-5"></span><span class="text-gold">folio</span></h2>
      <p class="text-gold text-muted">A collection of cinematic stories and moments.</p>
    </div>


    <div class="row g-4">

      <!-- Large Feature Tile (will lead to project page) -->
      <div class="col-lg-8">
        <a href="/project/wedding-film" class="bento-item position-relative rounded-4 overflow-hidden d-block">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" class="img-fluid" alt="">
          <div class="bento-overlay glass-bg d-flex align-items-center justify-content-center">
            <span class="fw-bold text-gold fs-4">Wedding Stories</span>
          </div>
        </a>
      </div>

      <!-- Lightbox Tile -->
      <div class="col-lg-4">
        <a href="https://www.youtube.com/watch?v=LXb3EKWsInQ" data-lightbox="video" class="bento-item position-relative rounded-4 overflow-hidden d-block">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" class="img-fluid" alt="">
          <div class="bento-overlay glass-bg d-flex align-items-center justify-content-center">
            <span class="fw-bold text-gold fs-5">Short Reel</span>
          </div>
        </a>
      </div>

      <!-- 2 Small Tiles -->
      <div class="col-lg-4">
        <a href="/project/commercial" class="bento-item rounded-4 overflow-hidden d-block position-relative">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" class="img-fluid">
          <div class="bento-overlay glass-bg d-flex align-items-center justify-content-center">
            <span class="fw-bold text-gold">Commercials</span>
          </div>
        </a>
      </div>

      <div class="col-lg-8">
        <a href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" data-lightbox="video" class="bento-item rounded-4 overflow-hidden d-block position-relative">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=600&q=80" class="img-fluid">
          <div class="bento-overlay glass-bg d-flex align-items-center justify-content-center">
            <span class="fw-bold text-gold fs-5">Music Video</span>
          </div>
        </a>
      </div>

    </div>

  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#myPortfolio");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#myPortfolio", {
            strings: ["Port"],
            typeSpeed: 100,
            backSpeed: 40,
            showCursor: false,
            backDelay: 1500,
            loop: false
          });

          observer.unobserve(entry.target); // Stop observing after first animation
        }
      });
    }, { threshold: 0.5 }); // Trigger when 50% of section is visible

    if (target) observer.observe(target);
  });
</script>

<style>
    .bento-item img {
  transition: transform .5s ease;
}

.bento-item:hover img {
  transform: scale(1.12);
}

.bento-overlay {
  position: absolute;
  inset: 0;
  opacity: 0;
  transition: .4s ease;
}

.bento-item:hover .bento-overlay {
  opacity: 1;
}

/* Glass Frost Background */
.glass-bg {
  backdrop-filter: blur(10px);
  background: rgba(0,0,0,0.45);
}

</style>
