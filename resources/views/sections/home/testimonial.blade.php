<section id="testimonials" class="py-5 position-relative" style="background:#0d0d0d; overflow:hidden;">

  <!-- Parallax Film Grain -->
  {{-- <div class="film-grain"></div> --}}
  <video class="film-grain-video" autoplay muted loop playsinline>
  <source src="https://www.pexels.com/download/video/7779052/" type="video/mp4">
</video>

  <div class="container" data-aos="fade-up">

    <div class="text-center mb-5">
      <h2 class="display-5 fw-bold hero-title"><span id="client" class="display-5 fw-bold"></span> <span class="text-gold">Say</span></h2>
      <p class="opacity-75">Real experiences. Real emotion. Real trust.</p>
    </div>

    <div class="swiper testimonialSwiper">

      <div class="swiper-wrapper">

        <!-- 1 -->
        <div class="swiper-slide testimonial-center">
          <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/women/44.jpg" class="client-img" alt="">
            <h4 class="mb-1">Sarah Daniels</h4>
            <div class="stars mb-2">★★★★★</div>
            <p>“The storytelling was beyond anything I expected. Every moment felt alive.”</p>
            <button class="video-btn" data-video="https://www.youtube.com/embed/4dBrOkFQ6p4">Watch Testimonial</button>
          </div>
        </div>

        <!-- 2 -->
        <div class="swiper-slide testimonial-center">
          <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/men/32.jpg" class="client-img" alt="">
            <h4 class="mb-1">Michael Carter</h4>
            <div class="stars mb-2">★★★★★</div>
            <p>“Professional, cinematic, and deeply emotional. They captured our story perfectly.”</p>
            <button class="video-btn" data-video="https://www.youtube.com/embed/4dBrOkFQ6p4">Watch Testimonial</button>
          </div>
        </div>

        <!-- 3 -->
        <div class="swiper-slide testimonial-center">
          <div class="testimonial-card">
            <img src="https://randomuser.me/api/portraits/women/65.jpg" class="client-img" alt="">
            <h4 class="mb-1">Olivia Martinez</h4>
            <div class="stars mb-2">★★★★★</div>
            <p>“The visuals felt like film. The editing, the music — everything was intentional.”</p>
            <button class="video-btn" data-video="https://www.youtube.com/embed/4dBrOkFQ6p4">Watch Testimonial</button>
          </div>
        </div>

      </div>

      <!-- Gold Arrows -->
      <div class="swiper-button-next gold-nav"></div>
      <div class="swiper-button-prev gold-nav"></div>

      <div class="swiper-pagination"></div>

    </div>
  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const target = document.querySelector("#client");
    let hasAnimated = false;

    // Create an Intersection Observer to detect when the section enters the viewport
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !hasAnimated) {
          hasAnimated = true; // Prevent multiple triggers

          new Typed("#client", {
            strings: ["What Clients"],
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
    /* Film Grain Overlay */
/* .film-grain {
  position:absolute;
  inset:0;
  background:url('https://randomuser.me/api/portraits/women/44.jpg');
  opacity:0.25;
  pointer-events:none;
  mix-blend-mode:overlay;
   animation: grainMove 6s infinite alternate ease-in-out;
}

@keyframes grainMove {
  0% {
    transform: translate(0, 0) scale(1.02);
  }
  50% {
    transform: translate(-1.5%, -1.5%) scale(1.04);
  }
  100% {
    transform: translate(1.5%, 1.5%) scale(1.02);
  }
} */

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


/* Center Focus Effect */
.testimonialSwiper .swiper-slide {
  transition:0.6s ease;
  transform:scale(0.85);
  opacity:0.45;
  filter:blur(2px);
}
.testimonialSwiper .swiper-slide-active {
  transform:scale(1);
  opacity:1;
  filter:none;
}

/* Card */
.testimonial-card {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.12);
  border-radius: 18px;
  padding: 2.5rem 2rem;
  text-align: center;
  backdrop-filter: blur(6px);
  transition: 0.4s ease;
}

/* Client Avatar */
.client-img {
  width:85px;
  height:85px;
  border-radius:50%;
  object-fit:cover;
  margin-bottom:1rem;
  border:2px solid var(--gold);
}

/* Stars */
.stars { color: var(--gold); letter-spacing:3px; }

/* Gold Slider Arrows */
.gold-nav {
  color: var(--gold) !important;
  font-weight:bold;
}

/* Video Button */
.video-btn {
  margin-top:1rem;
  background:transparent;
  border:1px solid var(--gold);
  padding:8px 18px;
  border-radius:8px;
  color:var(--gold);
  transition:0.3s ease;
}
.video-btn:hover { background:var(--gold); color:#000; }

</style>


<div id="videoModal" class="video-modal">
  <div class="video-wrapper">
    <span id="closeModal">&times;</span>
    <iframe id="videoFrame" src="" frameborder="0" allowfullscreen></iframe>
  </div>
</div>

<style>
.video-modal {
  position:fixed; inset:0;
  background:rgba(0,0,0,0.85);
  display:none; place-items:center;
  z-index:9999;
}
.video-wrapper { width:80%; max-width:900px; position:relative; }
#closeModal {
  position:absolute; top:-40px; right:0; cursor:pointer;
  font-size:2.5rem; color:var(--gold);
}
#videoFrame { width:100%; height:500px; border-radius:12px; }
</style>

<script>
document.querySelectorAll('.video-btn').forEach(btn=>{
  btn.onclick = () => {
    document.getElementById('videoFrame').src = btn.dataset.video;
    document.getElementById('videoModal').style.display = 'grid';
  };
});
document.getElementById('closeModal').onclick = () => {
  document.getElementById('videoFrame').src = "";
  document.getElementById('videoModal').style.display = 'none';
};
</script>


<style>
    /* Gold Pagination Dots */
.swiper-pagination-bullet {
  background: var(--gold) !important;
  opacity: 0.35;
  transition: 0.3s;
}
.swiper-pagination-bullet-active {
  opacity: 1;
}

/* Improve arrow click response */
.swiper-button-next,
.swiper-button-prev {
  color: var(--gold) !important;
  font-size: 24px;
  transition: 0.3s ease;
}
.swiper-button-next:hover,
.swiper-button-prev:hover {
  transform: scale(1.2);
}

</style>
