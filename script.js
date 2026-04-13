document.addEventListener("DOMContentLoaded", function () {
    const slider = document.querySelector(".best-selling-slider");
    const prevBtn = document.getElementById("best-selling-prevBtn");
    const nextBtn = document.getElementById("best-selling-nextBtn");
    let slideWidth = document.querySelector(".best-selling-product").offsetWidth + 15;
    let autoScroll;

    function scrollNext() {
        slider.style.transition = "transform 0.4s ease-in-out";
        slider.style.transform = `translateX(-${slideWidth}px)`;
        setTimeout(() => {
            slider.appendChild(slider.firstElementChild);
            slider.style.transition = "none";
            slider.style.transform = "translateX(0)";
        }, 400);
    }

    function scrollPrev() {
        slider.prepend(slider.lastElementChild);
        slider.style.transition = "none";
        slider.style.transform = `translateX(-${slideWidth}px)`;
        setTimeout(() => {
            slider.style.transition = "transform 0.4s ease-in-out";
            slider.style.transform = "translateX(0)";
        }, 10);
    }

    nextBtn.addEventListener("click", () => {
        clearInterval(autoScroll);
        scrollNext();
        autoScroll = setInterval(scrollNext, 3000);
    });

    prevBtn.addEventListener("click", () => {
        clearInterval(autoScroll);
        scrollPrev();
        autoScroll = setInterval(scrollNext, 3000);
    });

    autoScroll = setInterval(scrollNext, 3000);
});
