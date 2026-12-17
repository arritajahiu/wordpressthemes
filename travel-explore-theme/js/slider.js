document.addEventListener('DOMContentLoaded', function () {
    const slides = Array.from(document.querySelectorAll('.travel-slider .slide'));
    if (slides.length < 2) return;
    let current = 0;
    function showSlide(index) {
        slides[current].classList.remove('active');
        current = (index + slides.length) % slides.length;
        slides[current].classList.add('active');
    }
    const next = document.querySelector('.slider-next');
    const prev = document.querySelector('.slider-prev');
    if (next) next.addEventListener('click', function () { showSlide(current + 1); });
    if (prev) prev.addEventListener('click', function () { showSlide(current - 1); });
    window.setInterval(function () { showSlide(current + 1); }, 6000);
});