<section id="services" class="section py-5" >
  <div class="container">

    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold hero-title">
       <span id="do" class="display-5 fw-bold"></span>  <span class="text-gold">Do</span>
      </h2>
      <p class="opacity-75 mt-2">Cinematic production tailored to emotion and story.</p>
    </div>

    <div class="row g-4">

      <!-- 1 -->
      <div class="col-lg-6" data-aos="fade-up">
        <div class="bento-card" style="background-image:url('https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e');">
          <div class="bento-overlay"></div>
          <div class="bento-content">
            <h3 class="h3 mb-2">Wedding Films</h3>
            <p class="">Emotional storytelling with timeless visuals.</p>
            <span class="text-gold small">View Gallery →</span>
          </div>
        </div>
      </div>

      <!-- 2 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="120">
        <div class="bento-card" style="background-image:url('https://images.unsplash.com/photo-1484704849700-f032a568e944');">
          <div class="bento-overlay"></div>
          <div class="bento-content">
            <h3 class="h3 mb-2">Commercial Shoots</h3>
            <p class="">Brand stories with intentional cinematic direction.</p>
            <span class="text-gold small">See Work →</span>
          </div>
        </div>
      </div>

      <!-- 3 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="240">
        <div class="bento-card" style="background-image:url('https://images.unsplash.com/photo-1531058020387-3be344556be6');">
          <div class="bento-overlay"></div>
          <div class="bento-content">
            <h3 class="h3 mb-2">Music Videos</h3>
            <p class="">Rhythmic, expressive, and visually commanding.</p>
            <span class="text-gold small">Watch Reels →</span>
          </div>
        </div>
      </div>

      <!-- 4 -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="360">
        <div class="bento-card" style="background-image:url('https://images.unsplash.com/photo-1557161281-0e29a1d1a3f8');">
          <div class="bento-overlay"></div>
          <div class="bento-content">
            <h3 class="h3 mb-2">Post-Production</h3>
            <p class="">Color grading, sound design & storytelling flow.</p>
            <span class="text-gold small">See Before/After →</span>
          </div>
        </div>
      </div>

            <!-- Full Width Feature (5) -->
      <div class="col-12" data-aos="fade-up" data-aos-delay="420">
        <div class="bento-card bento-wide" style="background-image:url('https://images.unsplash.com/photo-1504384308090-c894fdcc538d');">
          <div class="bento-overlay"></div>
          <div class="bento-content">
            <h3 class="h2 fw-bold mb-2">Documentary Storytelling</h3>
            <p class="opacity-75 mb-3">
              Long-form storytelling that captures depth, humanity and emotional reality.
            </p>
            <span class="text-gold small">View Documentary Work →</span>
          </div>
        </div>
      </div>


    </div>
  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#do");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#do", {
            strings: ["What We"],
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
    #services {
  background: #0d0d0d;
}

/* Bento / Glass feel */
.bento-card {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(212, 175, 55, 0.15);
  backdrop-filter: blur(8px);
  border-radius: 18px;
  transition: 0.4s ease;
  cursor: pointer;
}

/* Hover Reveal Motion */
/* .bento-card:hover {
  transform: translateY(-6px);
  border-color: var(--gold);
} */

/* Dark Cinematic Overlay */
.bento-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.85); /* Very dark base */
  backdrop-filter: blur(3px);
  transition: 0.45s ease;
}

.bento-content h3 {
  color: #ffffff !important;
  text-shadow: 0 2px 8px rgba(0,0,0,0.9); /* sharp cinematic contrast */
}

.bento-content p, span{
     text-shadow: 0 2px 8px rgba(0,0,0,0.9); /* sharp cinematic contrast */
}





/* Headings spacing */
.bento-card h3 {
  font-family: 'Bebas Neue', sans-serif;
  letter-spacing: 1px;
}

.bento-card {
  position: relative;
  border-radius: 18px;
  overflow: hidden;
  min-height: 260px;
  display: flex;
  align-items: flex-end;
  border: 1px solid rgba(212, 175, 55, 0.18);
  cursor: pointer;
  transition: 0.45s ease;
  background-size: cover;
  background-position: center;
}

/* Dark Film Overlay */
/* .bento-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.747);
  backdrop-filter: blur(2px);
  transition: 0.45s ease;
} */

/* Text Content */
.bento-content {
  position: relative;
  z-index: 2;
  padding: 2rem;
}

/* Hover Motion Reveal */
.bento-card:hover .bento-overlay {
  background: rgba(0,0,0,0.25);
}

.bento-card:hover {
  transform: translateY(-6px) scale(1.02);
  border-color: var(--gold);
}

</style>




{{-- <section id="services" class="section py-5">
  <div class="container">

    <!-- Title -->
    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-4 fw-bold hero-title">
        What We <span class="text-gold">Do</span>
      </h2>
      <p class="opacity-75 mt-2">Cinematic production tailored to emotion and story.</p>
    </div>

    <div class="row g-4">

      <!-- Large Featured Service -->
      <div class="col-lg-6" data-aos="fade-right">
        <div class="bento-card p-4 h-100 d-flex flex-column justify-content-end">
          <h3 class="h2 mb-2">Wedding Films</h3>
          <p class="opacity-75">We capture the unscripted moments, the laughter, the tears, the warmth.</p>
          <span class="text-gold small">View Gallery →</span>
        </div>
      </div>

      <!-- Right Column 2 Stacked -->
      <div class="col-lg-6">
        <div class="row g-4 h-100">

          <div class="col-12" data-aos="fade-left">
            <div class="bento-card p-4">
              <h3 class="h3 mb-2">Commercial Shoots</h3>
              <p class="opacity-75">Cinematic ads and brand storytelling.</p>
              <span class="text-gold small">See Work →</span>
            </div>
          </div>

          <div class="col-12" data-aos="fade-left" data-aos-delay="200">
            <div class="bento-card p-4">
              <h3 class="h3 mb-2">Music Videos</h3>
              <p class="opacity-75">Creative expression meets visual rhythm.</p>
              <span class="text-gold small">Watch Reels →</span>
            </div>
          </div>

        </div>
      </div>

      <!-- Full Row Service -->
      <div class="col-12" data-aos="fade-up">
        <div class="bento-card p-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
          <div>
            <h3 class="h3 mb-2">Post-Production & Editing</h3>
            <p class="opacity-75 m-0">Color grading, sound design & story shaping.</p>
          </div>
          <span class="text-gold small mt-3 mt-md-0">See Before/After →</span>
        </div>
      </div>

    </div>
  </div>
</section> --}}

<style>
    /* #services {
    background: #0d0d0d;
    } */

    /* Bento / Glass feel */
    /* .bento-card {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(212, 175, 55, 0.15);
    backdrop-filter: blur(8px);
    border-radius: 18px;
    transition: 0.4s ease;
    cursor: pointer;
    } */

    /* Hover Reveal Motion */
    /* .bento-card:hover {
    transform: translateY(-6px);
    border-color: var(--gold);
    } */

    /* Headings spacing */
    /* .bento-card h3 {
    font-family: 'Bebas Neue', sans-serif;
    letter-spacing: 1px;
    } */

</style>
