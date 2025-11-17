<section id="trusted" class="py-5 position-relative" data-aos="fade-up">
  <div class="container text-center">

      <div class="text-center mb-5" data-aos="fade-up">
      <h2 class="display-4 fw-bold hero-title">
      <span id="trust" class="display-4 fw-bold"></span> <span class="text-gold"> By </span>
      </h2>
     <p class="text-white-50 mb-5">From intimate weddings to award-winning commercials</p>
    </div>


    <div class="swiper trustedSwiper">
      <div class="swiper-wrapper">

        <!-- Logos -->
        <div class="swiper-slide"><img src="{{asset('assets/images/partner1.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner2.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner3.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner4.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner5.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner6.png')}}"></div>
         <div class="swiper-slide"><img src="{{asset('assets/images/partner7.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner8.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner9.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner10.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner11.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner12.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner13.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner14.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner15.png')}}"></div>
        <div class="swiper-slide"><img src="{{asset('assets/images/partner16.png')}}"></div>

      </div>
    </div>

  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#trust");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#trust", {
            strings: ["Trusted"],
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
    #trusted {
  background: #0a0a0a;
}

.brand-title {
  font-family: 'Bebas Neue', sans-serif;
  letter-spacing: 1px;
  color: var(--gold);
}

/* Swiper Row Layout */
.trustedSwiper .swiper-wrapper {
  display: flex;
  align-items: center;
}

/* Logo Style */
.trustedSwiper img {
  height: 100%;
  opacity: 0.55;
  filter: grayscale(100%);
  transition: 0.4s ease;
}

/* Hover reveals the brand */
.trustedSwiper img:hover {
  opacity: 1;
  filter: grayscale(0%);
  transform: scale(1.07);
}

/* Edge Fade */
.trustedSwiper {
  mask-image: linear-gradient(to right, transparent, white 20%, white 80%, transparent);
}

.trustedSwiper .swiper-slide {
  width: auto !important; /* allows natural logo width */
  display: flex;
  justify-content: center;
  align-items: center;
}


</style>


