<section id="final-cta" class="py-5 text-center">
  <div class="container" data-aos="fade-up">

    <h2 class="display-5 fw-bold mb-3">
      <span id="experience" class="display-5 fw-bold"></span> <span class="text-gold">Storytelling</span>
    </h2>

    <p class="opacity-75 mb-4" style="max-width: 650px; margin: 0 auto;">
      Dive into behind-the-scenes films, passion projects, visual experiments, and the stories that shape our creative vision.
    </p>

    <a href="https://youtube.com/YOUR_CHANNEL" target="_blank" class="btn btn-gold px-5 py-3 mt-3">
      Visit Our YouTube Channel
    </a>

  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#experience");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#experience", {
            strings: ["Experience More of Our"],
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
    #final-cta {
  background: linear-gradient(180deg, #0d0d0d 0%, #101010 100%);
  padding: 100px 0;
}

#final-cta .text-gold {
  color: #ffd700;
}

.btn-gold {
  background: #ffd700;
  color: #111;
  border-radius: 30px;
  transition: 0.3s ease;
}

.btn-gold:hover {
  background: transparent;
  border: 1px solid #ffd700;
  color: #ffd700;
}

</style>
