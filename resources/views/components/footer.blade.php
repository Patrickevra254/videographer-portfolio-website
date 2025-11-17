<section id="footer" class="pt-5 pb-3 position-relative">

          <!-- Parallax Film Grain -->
  {{-- <div class="film-grain"></div> --}}
  <video class="film-grain-video" autoplay muted loop playsinline>
  <source src="https://media.istockphoto.com/id/2227857703/video/shooting-day-in-a-photography-studio-camera-crew-working-on-a-commercial-photo-shoot-of-a-bag.mp4?s=mp4-640x640-is&k=20&c=K_HECFGoVuJAVgFPQVfXWP5oWcyN_JhSJdDS1aZP1CQ=" type="video/mp4">
</video>

  <div class="film-grain-footer"></div>

  <div class="container">

    <div class="row g-5">

      <!-- Brand Column -->
      <div class="col-md-4">
        <h3 class="brand-title mb-3">TONERO</h3>
        <p class="text-white-50">
          Storytelling through intentional filmmaking — bringing emotions,
          movement and narrative to life.
        </p>

        <div class="d-flex gap-3 mt-3">
          <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
          <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
          <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-md-2">
        <h6 class="text-gold fw-bold mb-3">Links</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#showReel">Showreel</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="col-md-2">
        <h6 class="text-gold fw-bold mb-3">Services</h6>
        <ul class="list-unstyled footer-links">
          <li>Weddings</li>
          <li>Music Videos</li>
          <li>Commercial Ads</li>
          <li>Documentary</li>
        </ul>
      </div>

      <!-- Newsletter -->
      <div class="col-md-4">
        <h6 class="text-gold fw-bold mb-3">Get Updates</h6>
        <p class="text-white-50">Be the first to get new film releases & behind-the-scenes content.</p>

        <form class="d-flex mt-3 newsletter-form">
          <input type="email" class="form-control newsletter-input" placeholder="Email Address">
          <button class="btn newsletter-btn" type="submit"><i class="fa-solid fa-paper-plane"></i></button>
        </form>
      </div>

    </div>

    <hr class="my-4 border-secondary">

    <div class="text-center text-white-50 small">
      © {{ date('Y') }} YourBrand Studio — All Rights Reserved.
    </div>

  </div>
</section>


<style>
#footer {
  /* background: #050505; */
  background: #0a0a0a;
  position: relative;
  overflow: hidden;
  color: #fff;
}


.brand-title {
  font-family: 'Bebas Neue', sans-serif;
  color: var(--gold);
  font-size: 1.9rem;
}

/* Links */
.footer-links li {
  margin-bottom: 8px;
}

.footer-links a {
  text-decoration: none;
  color: rgba(255,255,255,0.55);
  transition: 0.3s;
}

.footer-links a:hover {
  color: var(--gold);
}

/* Social Icons */
.social-link {
  color: rgba(255,255,255,0.55);
  font-size: 1.2rem;
  transition: 0.3s ease;
}
.social-link:hover {
  color: var(--gold);
}

/* Newsletter */
.newsletter-form {
  background: #111;
  border-radius: 8px;
  overflow: hidden;
  border: 1px solid rgba(255,215,0,0.25);
}

.newsletter-input {
  background: #0f0f0f !important;
  border: none;
  color: #fff !important;
}

.newsletter-input::placeholder {
  color: rgba(255,255,255,0.55);
}

.newsletter-btn {
  background: var(--gold);
  border: none;
  color: #000;
  padding: 0 18px;
  transition: .3s;
}

.newsletter-btn:hover {
  background: #fff;
}

/* Optional subtle motion grain */
.film-grain-footer {
  position:absolute;
  inset:0;
  background:url('https://grainy-gradients.vercel.app/noise.svg');
  opacity:.13;
  pointer-events:none;
  mix-blend-mode:overlay;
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
