 <section id="pricing" class="py-5" style="background:#0a0a0a;">
  <div class="container text-center" data-aos="fade-up">

    <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-5 fw-bold hero-title">
       <span id="packages" class="display-5 fw-bold"></span> <span class="text-gold"> Packages </span>
      </h2>
     <p class="text-white-50 mb-5">Choose a package that fits your vision</p>
    </div>

    <div class="row justify-content-center g-4">

      <!-- Package 1 -->
      <div class="col-md-4">
        <div class="p-4 rounded-4 h-100" style="background:#111;">
          <h4 class="text-white fw-bold mb-3">Basic</h4>
          <p class="text-white-50 mb-4">Perfect for small shoots</p>
          <h3 class="fw-bold text-white mb-4" style="color:var(--gold);">$250</h3>

          <ul class="text-white-50 list-unstyled mb-4">
            <li class="mb-2">2 Hours Coverage</li>
            <li class="mb-2">One Camera Setup</li>
            <li class="mb-2">Basic Editing</li>
            <li class="mb-2">1 Revision</li>
          </ul>

          <a href="#contact" class="btn w-100 py-2" style="background:var(--gold); font-weight:600;">Get Started</a>
        </div>
      </div>

      <!-- Package 2 -->
      <div class="col-md-4">
        {{-- <div class="p-4 rounded-4 h-100 border" style="background:#151515; border-color:var(--gold); transform:scale(1.05);"> --}}
            <div class="p-4 rounded-4 h-100 border featured-package" style="background:#151515; border-color:var(--gold); transform:scale(1.05);">

          <h4 class="text-white fw-bold mb-3">Standard</h4>
          <p class="text-white-50 mb-4">Most Popular Package</p>
          <h3 class="fw-bold text-white mb-4" style="color:var(--gold);">$500</h3>

          <ul class="text-white-50 list-unstyled mb-4">
            <li class="mb-2">5 Hours Coverage</li>
            <li class="mb-2">Dual Camera Setup</li>
            <li class="mb-2">Cinematic Editing</li>
            <li class="mb-2">2 Revisions</li>
          </ul>

          <a href="#contact" class="btn w-100 py-2" style="background:var(--gold); font-weight:600;">Book Package</a>
        </div>
      </div>

      <!-- Package 3 -->
      <div class="col-md-4">
        <div class="p-4 rounded-4 h-100" style="background:#111;">
          <h4 class="text-white fw-bold mb-3">Premium</h4>
          <p class="text-white-50 mb-4">For full creative productions</p>
          <h3 class="fw-bold text-white mb-4" style="color:var(--gold);">$1200</h3>

          <ul class="text-white-50 list-unstyled mb-4">
            <li class="mb-2">Full Day Shoot</li>
            <li class="mb-2">Professional Lighting & Audio</li>
            <li class="mb-2">Advanced Cinematic Edit</li>
            <li class="mb-2">Unlimited Revisions</li>
          </ul>

          <a href="#contact" class="btn w-100 py-2" style="background:var(--gold); font-weight:600;">Start Your Project</a>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#packages");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#packages", {
            strings: ["Explore Our"],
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
#pricing .btn {
  position: relative;
  overflow: hidden;
}

#pricing .btn::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(120deg, transparent, rgba(255,255,255,0.35), transparent);
  transform: translateX(-100%);
  transition: .6s ease;
}

#pricing .btn:hover::after {
  transform: translateX(100%);
}

/* Featured Package Hover Animation */
.featured-package {
  position: relative;
  transition: transform .45s ease, box-shadow .45s ease;
  overflow: hidden;
}

/* Slight 3D lift & tilt */
.featured-package:hover {
  transform: scale(1.07) translateY(-8px) rotateX(5deg);
  box-shadow: 0 25px 40px rgba(0,0,0,0.55);
}

/* Gold Light Sweep Highlight */
.featured-package::after {
  content: "";
  position: absolute;
  top: 0;
  left: -150%;
  width: 60%;
  height: 100%;
  background: linear-gradient(115deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.25) 50%, rgba(255,255,255,0) 100%);
  transform: skewX(-18deg);
  transition: .8s ease;
}

/* Sweep animation on hover */
.featured-package:hover::after {
  left: 150%;
}

/* Smooth edges for cinematic feel */
.featured-package {
  border-radius: 1.3rem;
}

</style>

{{-- <section id="premium-pricing" class="py-5 position-relative">
  <div class="container" data-aos="fade-up">

    <div class="text-center mb-5">
      <h2 class="display-4 fw-bold brand-title">Cinematic Packages</h2>
      <p class="text-white-50">Crafted for brands, films, and timeless stories</p>
    </div>

    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-lg-4">
        <div class="premium-card p-4 rounded-4">
          <h3 class="text-white fw-bold mb-3">Documentary</h3>
          <p class="text-white-50 mb-3">For interviews, storytelling & narratives</p>
          <div class="price mb-4">$850+</div>
          <ul class="text-white-50 list-unstyled mb-4">
            <li>Director + Videographer</li>
            <li>2-3 Camera Setup</li>
            <li>Full Narrative Edits</li>
          </ul>
          <a href="#contact" class="cta-btn">Enquire</a>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-lg-4">
        <div class="premium-card p-4 rounded-4 highlight-card">
          <h3 class="text-white fw-bold mb-3">Commercial</h3>
          <p class="text-white-50 mb-3">For brands, ads & product launches</p>
          <div class="price mb-4">$1500+</div>
          <ul class="text-white-50 list-unstyled mb-4">
            <li>Creative Direction</li>
            <li>Pro Lighting & Crew</li>
            <li>Color Graded Master Output</li>
          </ul>
          <a href="#contact" class="cta-btn">Request Quote</a>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-lg-4">
        <div class="premium-card p-4 rounded-4">
          <h3 class="text-white fw-bold mb-3">Wedding Film</h3>
          <p class="text-white-50 mb-3">A timeless cinematic love story</p>
          <div class="price mb-4">$1000+</div>
          <ul class="text-white-50 list-unstyled mb-4">
            <li>Full-Day Coverage</li>
            <li>Story-Based Editing</li>
            <li>Trailer + Full Film</li>
          </ul>
          <a href="#contact" class="cta-btn">Book Wedding Film</a>
        </div>
      </div>

    </div>
  </div>
</section> --}}

{{-- <style>
        .premium-card {
    background: #0f0f0f;
    border: 1px solid #222;
    transition: .4s;
    }

    .highlight-card {
    border-color: var(--gold);
    transform: translateY(-8px);
    }

    .premium-card:hover {
    border-color: var(--gold);
    transform: translateY(-6px);
    }

    .price {
    font-size: 2rem;
    font-weight: 700;
    color: var(--gold);
    }

    .cta-btn {
    display: inline-block;
    padding: 10px 32px;
    background: var(--gold);
    color: #000;
    font-weight: 600;
    border-radius: 50px;
    }

</style> --}}
