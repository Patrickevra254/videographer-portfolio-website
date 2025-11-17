<section id="about" class="section py-5">
      <!-- Parallax Film Grain -->
  {{-- <div class="film-grain"></div> --}}
  <video class="film-grain-video" autoplay muted loop playsinline>
  <source src="https://www.pexels.com/download/video/7779052/" type="video/mp4">
</video>

  <div class="container">
    <div class="row align-items-center">

      <!-- Image -->
      {{-- <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
        <div class="about-img-wrapper rounded-4 overflow-hidden shadow-lg">
          <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d" class="img-fluid" alt="Filmmaker Portrait">
        </div>
      </div> --}}

      <!-- Video Blob -->
<div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
  <div class="video-blob-wrapper shadow-lg">
    <video class="video-blob" autoplay muted loop playsinline>
      <source src="https://media.istockphoto.com/id/1132484231/video/view-of-working-camera-lens.mp4?s=mp4-640x640-is&k=20&c=_V7Ok6ebCAFxFBBF89_q3xbYMdGnj7BWXMZFGv2NMKs=" type="video/mp4">
    </video>
  </div>
</div>


      <!-- Text -->
      <div class="col-lg-7" data-aos="fade-left">
        <h2 class="display-4 fw-bold mb-3 hero-title">
          <span id="lens"></span> <span  class="text-gold">Lens</span>
        </h2>

        <p class="mb-4 opacity-75">
          We believe film is more than visuals — it is emotion, rhythm, memory, and light.
          Our work focuses on capturing the subtle tension between reality and storytelling.
          Every frame is crafted with intention.
        </p>

        <p class="mb-4 opacity-75">
          Whether it’s a wedding story, a brand film, or a personal narrative — our goal stays the same:
          to make you *feel* something.
        </p>

        <a href="#contact" class="btn btn-gold px-4 py-3">Book a Session</a>
      </div>

    </div>
  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#lens");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#lens", {
            strings: ["Behind the"],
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
#about {
  background: #0a0a0a;
  position: relative;
  overflow: hidden; /* ✅ Ensures video covers the whole area cleanly */
}

.about-img-wrapper img {
  object-fit: cover;
  width: 100%;
  height: 480px;
  filter: brightness(0.85);
  transition: 0.5s ease;
}

.about-img-wrapper:hover img {
  filter: brightness(1);
  transform: scale(1.05);
}

/* .about-text {
  font-size: 1.1rem;
  line-height: 1.7;
  max-width: 600px;
} */

#about {
  background: linear-gradient(180deg, #0d0d0d 0%, #111 100%);
}

.video-blob-wrapper {
  width: 100%;
  height: 480px;
  overflow: hidden;
  border-radius: 30px; /* backup rounding */
  position: relative;
}

.video-blob {
  width: 100%;
  height: 100%;
  object-fit: cover;
  filter: brightness(0.85);
  animation: blobMove 8s ease-in-out infinite alternate;
  clip-path: path("M305.5,0.5 C426.2,13.7 512,103.3 511.5,223.5 C511,343.7 423,450.5 305.5,450.5 C188,450.5 0,357.2 0,225.5 C0,93.8 184.8,-12.8 305.5,0.5 Z");
  /* ↑ Organic blob path shape */
}

@keyframes blobMove {
  0% {
    clip-path: path("M305.5,0.5 C426.2,13.7 512,103.3 511.5,223.5 C511,343.7 423,450.5 305.5,450.5 C188,450.5 0,357.2 0,225.5 C0,93.8 184.8,-12.8 305.5,0.5 Z");
  }
  100% {
    clip-path: path("M280.1,7.4 C406.4,18.3 508.2,112.7 506.6,230.4 C505,348.1 411,451.2 286.3,449.7 C161.6,448.2 0,366.1 0,225.5 C0,84.9 153.9,-3.6 280.1,7.4 Z");
  }
}

.film-grain-video {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  opacity: 0.40;
  mix-blend-mode: soft-light;
  pointer-events: none;
  /* filter: blur(1px); */
}

.film-grain-video {
  animation: grainDrift 12s ease-in-out infinite alternate;
}

@keyframes grainDrift {
  0% { transform: scale(1.02) translate(0,0); }
  50% { transform: scale(1.05) translate(-1%, -1%); }
  100% { transform: scale(1.03) translate(1%, 1%); }
}

</style>
