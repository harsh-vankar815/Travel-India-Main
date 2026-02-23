let menuBar = document.querySelector('#menu-bar');
let navbar = document.querySelector('header .navbar');
let imgBtn = document.querySelectorAll('.img-btn');

window.onscroll = function() {
    if (menuBar) menuBar.classList.remove('fa-times');
    if (navbar) navbar.classList.remove('active');
};

if (menuBar && navbar) {
    menuBar.addEventListener('click', function() {
        menuBar.classList.toggle('fa-times');
        navbar.classList.toggle('active');
    });
}

// Hero slider - click to change
if (imgBtn && imgBtn.length > 0) {
    imgBtn.forEach(btn =>{
        btn.addEventListener('click', ()=>{
            let activeBtn = document.querySelector('.controls .active');
            if(activeBtn) activeBtn.classList.remove('active');
            btn.classList.add('active');
            let src = btn.getAttribute('data-src');
            let imgSlider = document.querySelector('#img-slider');
            if(imgSlider) imgSlider.src = src;
        });
    });
    // Auto-change hero image every 4 seconds
    let currentSlide = 0;
    setInterval(function() {
        if (!imgBtn.length) return;
        currentSlide = (currentSlide + 1) % imgBtn.length;
        let activeBtn = document.querySelector('.controls .active');
        if(activeBtn) activeBtn.classList.remove('active');
        imgBtn[currentSlide].classList.add('active');
        let imgSlider = document.querySelector('#img-slider');
        if(imgSlider) imgSlider.src = imgBtn[currentSlide].getAttribute('data-src');
    }, 4000);
}

// Swiper initialization
if (document.querySelector(".review-slider")) {
    var swiper = new Swiper(".review-slider", {
        spaceBetween: 20,
        loop:true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: {
              slidesPerView: 1,
            },
            768: {
              slidesPerView: 2,
            },
            1024: {
              slidesPerView: 3,
            },
        },
    });
}
