<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Videographer Portfolio</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

     <!--swiper js Animation -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    <!-- Custom Theme -->
    <link href="{{ asset('css/portfolio.css') }}" rel="stylesheet">
</head>
<body data-bs-spy="scroll" data-bs-target="#mainNav" data-bs-offset="120" tabindex="0">


    @include('components.navbar')

    @include('sections.home.hero')

    @include('sections.home.about')

    @include('sections.home.services')

    @include('sections.home.portfolio')

    @include('sections.home.showReel')

    @include('sections.home.trustedBy')

    @include('sections.home.testimonial')

     @include('sections.home.cta')

    @include('sections.home.pricing')

     @include('sections.home.contact')

     @include('sections.home.faq')

     @include('sections.home.youtubeLink')

    {{-- @include('sections.home.hero2') --}}

    @include('components.footer')

    <!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>AOS.init({ duration: 1000, once: true });</script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

{{-- typed js --}}
<script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
</body>
</html>

{{-- slider for testimonial section --}}
<script>
var swiper = new Swiper(".testimonialSwiper", {
  loop: true,
  centeredSlides: true,
  slidesPerView: 1,
  spaceBetween: 40,
  speed: 1200, // smooth slide transition
  autoplay: {
    delay: 8000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev"
  },
  breakpoints: {
    768: { slidesPerView: 1.5 },
    1200: { slidesPerView: 2.2 }
  }
});
</script>

{{-- slider for partners section --}}
<script>
var trustedSwiper = new Swiper(".trustedSwiper", {
  loop: true,
  speed: 6000,
  autoplay: {
    delay: 0,
    disableOnInteraction: false,
    pauseOnMouseEnter: true
  },
  slidesPerView: 'auto',
  spaceBetween: 70,
  allowTouchMove: false,

});

</script>
