<section id="contact" class="py-5 position-relative" data-aos="fade-up">
  <!-- Film Grain -->
  {{-- <div class="film-grain"></div> --}}

    <!-- Parallax Film Grain -->
  {{-- <div class="film-grain"></div> --}}
  <video class="film-grain-video" autoplay muted loop playsinline>
  <source src="https://www.pexels.com/download/video/7779052/" type="video/mp4">
</video>

  <div class="container">

    <!-- Section Header -->
    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold hero-title">
        <span id="contactUs" class="display-5 fw-bold"></span> <span class="text-gold">Together</span>
      </h2>
      <p class="text-white-50">Share your vision — we bring it to life.</p>
    </div>

    <div class="row align-items-center g-5">

      <!-- Text Column -->
      <div class="col-lg-5" data-aos="fade-right">

        <p class="text-white-50 mb-4">
          Whether it's a wedding, music video, brand story, or documentary — every story deserves intentional filmmaking.
        </p>

        <div class="mb-3">
          <i class="fa-solid fa-envelope text-gold me-2"></i>
          <span class="text-white-50">studio@yourbrand.com</span>
        </div>

        <div class="mb-4">
          <i class="fa-brands fa-whatsapp text-gold me-2"></i>
          <span class="text-white-50">+234 813 000 0000</span>
        </div>

        <!-- WhatsApp CTA -->
        <a href="https://wa.me/2348135133910?text=Hi! I’d like to start a project."
           class="btn whatsapp-btn d-inline-flex align-items-center gap-2">
          <i class="fa-brands fa-whatsapp"></i> Start Project on WhatsApp
        </a>

      </div>

      <!-- Form Column -->
      <div class="col-lg-7" data-aos="fade-left">
        <form class="contact-form p-4 rounded-4">
          <div class="row g-3">
            <div class="col-md-6">
              <input type="text" class="form-control form-dark" placeholder="Your Name">
            </div>
            <div class="col-md-6">
              <input type="email" class="form-control form-dark" placeholder="Email Address">
            </div>
            <div class="col-md-12">
              <input type="text" class="form-control  form-dark" placeholder="Project Type (Wedding, Music Video, etc.)">
            </div>
            <div class="col-md-12">
              <textarea rows="4" class="form-control form-dark" placeholder="Tell me about your project"></textarea>
            </div>
          </div>

          <button type="submit" class="btn submit-btn mt-4 w-100 fw-semibold">
            Send Message
          </button>
        </form>
      </div>

    </div>
  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#contactUs");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#contactUs", {
            strings: ["Let’s Create"],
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
#contact {
  background: #0a0a0a;
  position: relative;
  overflow: hidden; /* ✅ Ensures video covers the whole area cleanly */
}

.brand-title {
  color: var(--gold);
}

/* Form */
.contact-form {
  background: #111;
  border: 1px solid rgba(255, 215, 0, 0.25);
}

.form-dark {
  background: #0f0f0f;
  border: 1px solid #222;
  color: #fff;
  transition: 0.4s ease;
}

.form-dark:focus {
  border-color: var(--gold);
  box-shadow: 0 0 0 4px rgba(255,215,0,0.2);
}

/* Submit Button */
.submit-btn {
  background: var(--gold);
  color: #000;
  padding: 12px 0;
  transition: .3s;
}

.submit-btn:hover {
  transform: translateY(-4px);
  box-shadow: 0px 8px 22px rgba(255,215,0,0.35);
}

/* Film Grain Overlay */
/* .film-grain {
  position:absolute;
  inset:0;
  background:url('https://grainy-gradients.vercel.app/noise.svg');
  opacity:.23;
  pointer-events:none;
  mix-blend-mode:overlay;
} */

/* WhatsApp CTA Button */
.whatsapp-btn {
  background: transparent;
  border: 1px solid var(--gold);
  padding: 10px 18px;
  border-radius: 8px;
  color: var(--gold);
  font-weight: 600;
  transition: .35s ease;
}

.whatsapp-btn:hover {
  background: var(--gold);
  color: #000;
  transform: translateY(-4px);
  box-shadow: 0 8px 22px rgba(255,215,0,0.35);
}

/* Lighten placeholder text */
.form-dark::placeholder {
  color: rgba(255,255,255,0.65) !important;
}

/* Also ensure input text is visible */
.form-dark {
  color: #000 !important;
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
