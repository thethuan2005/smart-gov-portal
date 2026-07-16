/*=========================================
 SMART GOV PORTAL
=========================================*/

document.addEventListener("DOMContentLoaded", function () {

    /*==========================
        NAVBAR
    ==========================*/

    const navbar = document.querySelector(".navbar");

    window.addEventListener("scroll", function () {

        if (window.scrollY > 80) {

            navbar.classList.add("scrolled");

        } else {

            navbar.classList.remove("scrolled");

        }

    });

    /*==========================
        BACK TO TOP
    ==========================*/

    const backTop = document.getElementById("backTop");

    if (backTop) {

        window.addEventListener("scroll", function () {

            if (window.scrollY > 300) {

                backTop.classList.add("show");

            } else {

                backTop.classList.remove("show");

            }

        });

        backTop.addEventListener("click", function () {

            window.scrollTo({

                top: 0,

                behavior: "smooth"

            });

        });

    }

    /*==========================
        COUNTER
    ==========================*/

    const counters = document.querySelectorAll(".counter");

    const runCounter = () => {

        counters.forEach(counter => {

            const target = Number(counter.dataset.target);

            let current = 0;

            const step = Math.ceil(target / 100);

            function update() {

                current += step;

                if (current >= target) {

                    counter.innerHTML = target.toLocaleString();

                } else {

                    counter.innerHTML = current.toLocaleString();

                    requestAnimationFrame(update);

                }

            }

            update();

        });

    }

    if (counters.length > 0) {

        runCounter();

    }

    /*==========================
        FADE UP
    ==========================*/

    const observer = new IntersectionObserver(entries => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                entry.target.classList.add("show");

            }

        });

    });

    document.querySelectorAll(".fade-up").forEach(el => {

        observer.observe(el);

    });

    /*==========================
        SEARCH
    ==========================*/

    const search = document.querySelector(".search-input");

    if (search) {

        search.addEventListener("keyup", function () {

            if (this.value.length > 0) {

                this.style.borderColor = "#0d6efd";

            } else {

                this.style.borderColor = "#dee2e6";

            }

        });

    }

    /*==========================
        CARD HOVER
    ==========================*/

    document.querySelectorAll(".news-card,.procedure-card,.feature-card").forEach(card => {

        card.addEventListener("mouseenter", function () {

            this.style.transform = "translateY(-10px)";

        });

        card.addEventListener("mouseleave", function () {

            this.style.transform = "translateY(0)";

        });

    });

    /*==========================
        LOADING
    ==========================*/

    window.onload = function () {

        document.body.classList.add("loaded");

    }

});