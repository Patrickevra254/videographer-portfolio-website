<section id="hero" class="hero-fullscreen d-flex align-items-center justify-content-center text-center">

  <!-- Background Video -->
  <video autoplay muted loop playsinline class="hero-video">
    <source src="https://media.istockphoto.com/id/1405011860/video/filming-a-cooking-show.mp4?s=mp4-640x640-is&k=20&c=_EEfEi0NTY8s9XqtvyMZQpkenBx4Q7YfTob8WC4BETQ=" type="video/mp4">
  </video>

  <!-- Overlay -->
  <div class="hero-overlay"></div>

  <!-- Content -->
  <div class="container hero-content" data-aos="fade-up">
    <h1 class="mb-3">Crafting <span class="text-gold">Visual Stories</span> With Emotion</h1>
    <p class="mb-4">
      Every frame carries intention — every shot holds meaning.
    </p>

    <div class="d-flex justify-content-center gap-3">
      <a href="#portfolio" class="btn btn-gold">View Work</a>
      <a href="#contact" class="btn btn-outline-gold">Hire Us</a>
    </div>
  </div>

</section>

<style>
    .hero-fullscreen {
  position: relative;
  min-height: 100vh;
  padding-top: 100px; /* Prevent Nav Overlap */
  overflow: hidden;
  color: #fff;
}

.hero-video {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -2;
}

.hero-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.55);
  backdrop-filter: blur(2px);
  z-index: -1;
}

.hero-content {
  z-index: 5;
}

</style>
