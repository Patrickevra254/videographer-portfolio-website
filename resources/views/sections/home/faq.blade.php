<section id="faq" class="py-5" style="background:#0a0a0a;">
  <div class="container">

    <!-- Section Title -->
     <div class="text-center mb-5">
      <h2 class="display-5 fw-bold hero-title">
        <span id="questions" class="display-5 fw-bold"></span> <span class="text-gold">Questions</span>
      </h2>
      <p class="text-white-50">Clear answers to guide your project decisions.</p>
    </div>

    <div class="accordion accordion-flush" id="faqAccordion">

      <!-- Item 1 -->
      <div class="accordion-item bg-transparent  border-gold" data-aos="fade-up" data-aos-delay="50">
        <h2 class="accordion-header" id="q1">
          <button class="accordion-button collapsed text-white bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#a1">
            How long does a typical project take?
          </button>
        </h2>
        <div id="a1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-white-50">
            Most video projects are completed within 1–3 weeks depending on scope.
          </div>
        </div>
      </div>

      <!-- Item 2 -->
      <div class="accordion-item bg-transparent border-bottom border-secondary" data-aos="fade-up" data-aos-delay="100">
        <h2 class="accordion-header" id="q2">
          <button class="accordion-button collapsed text-white bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#a2">
            Do you work with all types of brands?
          </button>
        </h2>
        <div id="a2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-white-50">
            Yes — from startups to established companies, we tailor visuals to your identity.
          </div>
        </div>
      </div>

      <!-- Item 3 -->
      <div class="accordion-item bg-transparent  border-gold" data-aos="fade-up" data-aos-delay="150">
        <h2 class="accordion-header" id="q3">
          <button class="accordion-button collapsed text-white bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#a3">
            Can I customize a package?
          </button>
        </h2>
        <div id="a3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-white-50">
            Absolutely — we tailor each project to match your vision.
          </div>
        </div>
      </div>

      <!-- Item 4 -->
      <div class="accordion-item bg-transparent border-bottom border-secondary" data-aos="fade-up" data-aos-delay="200">
        <h2 class="accordion-header" id="q4">
          <button class="accordion-button collapsed text-white bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#a4">
            Do you require a deposit?
          </button>
        </h2>
        <div id="a4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body text-white-50">
            Yes — a 50% deposit is required to secure booking.
          </div>
        </div>
      </div>

    </div>

  </div>
</section>


<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#questions");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#questions", {
            strings: ["Frequently Asked"],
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
    /* Gold highlight when opened */
 #faq .accordion-button:not(.collapsed) {
  color: var(--gold) !important;
  border: none;
}

/* Remove default weird blue glow */
#faq .accordion-button:focus {
  box-shadow: none !important;
}
#faq {
  background: #080808;
  padding: 60px 0;
}

#faq .accordion-item {
  background: #0e0e0e;
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 8px;
  margin-bottom: 14px;
  position: relative;
  overflow: hidden;
}

#faq .accordion-item::before {
  content: "";
  position: absolute;
  inset: 0;
  pointer-events: none;
  border-radius: 8px;
  opacity: 0;
  transition: opacity .35s ease;
  box-shadow: 0 0 25px rgba(255, 215, 0, 0.45),
              0 0 50px rgba(255, 215, 0, 0.15);
}

#faq .accordion-item:hover::before {
  opacity: 1;
}

/* Default (closed) button text weight = medium */
/* Default (closed) state */
#faq .accordion-button {
  background: #0e0e0e;
  color: #fff;
  font-weight: 300;
  font-size: 0.9rem; /* base size */
  border: none;
  padding: 18px 20px;
  transition: color .35s ease, font-weight .35s ease, font-size .35s ease;
}

/* Open (active) state */
#faq .accordion-button:not(.collapsed) {
  background: #111;
  color: #ffd700;
  font-weight: 600;
  font-size: 1.1rem; /* Slightly bigger */
}



#faq .accordion-body {
  background: #0e0e0e;
  color: #dcdcdc;
  padding: 20px;
  line-height: 1.6;
}


</style>
