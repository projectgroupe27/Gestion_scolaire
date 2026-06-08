(function () {
    const slides = document.querySelectorAll('.hero-slider .slide');
    const dots   = document.querySelectorAll('.slider-dots .dot');
    let current  = 0;
    let timer;

    function goToSlide(index) {
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');
        current = (index + slides.length) % slides.length;
        slides[current].classList.add('active');
        dots[current].classList.add('active');
    }

    // Expose pour les onclick des dots
    window.goToSlide = goToSlide;

    function startAuto() {
        clearInterval(timer);
        timer = setInterval(function () {
            goToSlide(current + 1);
        }, 4000); // change d'image toutes les 4 secondes
    }

    // Pause au survol du slider
    const slider = document.querySelector('.hero-slider');
    slider.addEventListener('mouseenter', function () { clearInterval(timer); });
    slider.addEventListener('mouseleave', startAuto);

    startAuto();
})();