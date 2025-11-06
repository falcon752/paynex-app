/**
 * @theme           Voxpor
 * @fileoverview    Main JavaScript functionality for Voxpor
 * @version         1.0.0
 * @author          Evonicmedia
 * @charset         UTF-8
 * @language        en
 * @description     Handles all interactive features including navigation, 
 *                  sliders, forms, and animations for the Voxpor website
 **/

// ===== Custom JavaScript for Voxpor Theme =====

// ===== AOS =====
document.addEventListener("DOMContentLoaded", () => {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            once: true
        });
    }
});
// ===== End of AOS =====

// ===== Contact & Reply Forms =====
document.addEventListener("DOMContentLoaded", () => {
    // 10.1. Contact Form Section
    const contactForm = document.querySelector(".ContactForm");
    if (contactForm) {
        const contactSuccess = contactForm.nextElementSibling;

        contactForm.addEventListener("submit", (event) => {
            event.preventDefault();

            if (contactForm.checkValidity()) {
                contactSuccess.classList.remove("d-none");
                setTimeout(() => {
                    contactSuccess.classList.add("d-none");
                }, 5000);
                contactForm.reset();
                contactForm.classList.remove("was-validated");
            } else {
                contactForm.classList.add("was-validated");
            }
        });
    }

    // 6.2. Reply Section
    const replyForm = document.querySelector(".ReplyForm");
    if (replyForm) {
        const replySuccess = replyForm.nextElementSibling;

        replyForm.addEventListener("submit", (event) => {
            event.preventDefault();

            if (replyForm.checkValidity()) {
                replySuccess.classList.remove("d-none");
                setTimeout(() => {
                    replySuccess.classList.add("d-none");
                }, 5000);
                replyForm.reset();
                replyForm.classList.remove("was-validated");
            } else {
                replyForm.classList.add("was-validated");
            }
        });
    }
});
// ===== End of Contact & Reply Forms =====

// ===== 1.0. Header Section =====

// ===== Sidebar Toggle Script =====

// Define the open_aside and close_aside functions
function open_aside() {
    "use strict";
    const sidepanel = document.getElementById("mySidenav");
    if (sidepanel) {
        sidepanel.style.left = "0";
    } else {
        console.error("Error: Side panel element not found!");
    }
}

function close_aside() {
    "use strict";
    const sidepanel = document.getElementById("mySidenav");
    if (sidepanel) {
        sidepanel.style.left = "-355px";
    } else {
        console.error("Error: Side panel element not found!");
    }
}

document.addEventListener("DOMContentLoaded", () => {
    const sidepanel = document.getElementById("mySidenav");
    const overlay = document.getElementById("overlay");
    const openBtn = document.querySelector(".open-aside");
    const closeBtn = sidepanel ? sidepanel.querySelector(".fa-xmark") : null;
    const slideToggle = document.getElementById("slid-btn");
    const slideDropdown = document.getElementById("slid-drop");

    if (sidepanel && overlay && openBtn && closeBtn) {
        // 🔓 Open sidebar
        openBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            open_aside();
            document.body.classList.add("aside-open");
            overlay.style.display = "block";

            setTimeout(() => {
                document.addEventListener("click", handleOutsideClick);
            }, 0);
        });

        // Close sidebar
        closeBtn.addEventListener("click", () => {
            close_aside();
            document.body.classList.remove("aside-open");
            overlay.style.display = "none";
        });

        overlay.addEventListener("click", () => {
            close_aside();
            document.body.classList.remove("aside-open");
            overlay.style.display = "none";
        });

        function handleOutsideClick(e) {
            if (!sidepanel.contains(e.target) && !openBtn.contains(e.target)) {
                close_aside();
                document.body.classList.remove("aside-open");
                overlay.style.display = "none";
                document.removeEventListener("click", handleOutsideClick);
            }
        }
    }

    // Dropdown toggle
    if (slideToggle && slideDropdown) {
        slideToggle.addEventListener("click", (e) => {
            e.stopPropagation();
            slideDropdown.classList.toggle("aside-dropdwon");
        });

        // Click outside dropdown to close
        document.addEventListener("click", (e) => {
            if (!slideDropdown.contains(e.target) && !slideToggle.contains(e.target)) {
                slideDropdown.classList.remove("aside-dropdwon");
            }
        });
    }
});


// Optional: Hover dropdown for navbar if needed
const dropdowns = document.querySelectorAll('.navbar .dropdown');
dropdowns.forEach(dropdown => {
    const dropdownMenu = dropdown.querySelector('.dropdown-menu');
    dropdownMenu.style.maxHeight = '0';
    dropdown.addEventListener('mouseenter', () => {
        dropdownMenu.style.maxHeight = `${dropdownMenu.scrollHeight}px`;
        dropdownMenu.style.visibility = 'visible';
    });
    dropdown.addEventListener('mouseleave', () => {
        dropdownMenu.style.visibility = 'hidden';
        dropdownMenu.style.maxHeight = '0';
    });
});

// ===== End of 1.0. Header Section =====


// ===== 1.11. Footer Section =====
const newsletterForm = document.getElementById('newsletterForm');
if (newsletterForm) {
    newsletterForm.addEventListener('submit', function (event) {
        event.preventDefault();

        if (newsletterForm.checkValidity()) {
            const footersuccessMessage = document.getElementById('footersuccessMessage');

            if (footersuccessMessage) {
                footersuccessMessage.style.display = 'block';

                setTimeout(() => {
                    footersuccessMessage.style.display = 'none';
                }, 5000);
            }

            newsletterForm.reset();
            newsletterForm.classList.remove('was-validated');
        } else {
            newsletterForm.classList.add('was-validated');
        }
    });
}
// ===== End of 1.11. Footer Section =====

// ===== 1.3. Partners Section =====
let brands1 = document.querySelector(".BrandSlider");
if (brands1 !== null) {
    $(".BrandSlider").slick({
        arrows: false,
        dots: false,
        infinite: true,
        speed: 3000,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 0,
        cssEase: "linear",
        variableWidth: true, // Add this option
        responsive: [
            {
                breakpoint: 1400,
                settings: {
                    slidesToShow: 5,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 1200,
                settings: {
                    slidesToShow: 4,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 991,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                }
            },
            {
                breakpoint: 767,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1,
                    centerMode: false
                }
            },
            {
                breakpoint: 320,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1,
                    centerMode: false
                }
            }
        ]
    });
}
// ===== End of 1.3. Partners Section =====

// ===== 1.6. Gallery Section =====
$(document).ready(function () {
    $('.gallery-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2000,
        dots: true,
        arrows: false,
        responsive: [
            {
                breakpoint: 1024,
                settings: {
                    slidesToShow: 2,
                },
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 1,
                },
            },
        ],
    });
});
// ===== End of 1.6. Gallery Section =====

// ===== 1.7. Testimonials Section =====
document.addEventListener("DOMContentLoaded", () => {
    const testimonials = document.querySelectorAll(".testimonial-content");
    let currentIndex = 0;

    const showTestimonial = (index) => {
        testimonials.forEach((testimonial, idx) => {
            testimonial.classList.toggle("d-none", idx !== index);
            testimonial.classList.toggle("active", idx === index);
        });
    };

    const autoPlay = () => {
        currentIndex = (currentIndex + 1) % testimonials.length;
        showTestimonial(currentIndex);
    };

    setInterval(autoPlay, 3000);
});
// ===== End of  1.7. Testimonials Section =====
// ===== 12.1. Coming Soon Section =====
if (document.querySelector("#timer")) {
    document.addEventListener("DOMContentLoaded", () => {
        function startTimer(days) {
            const targetDate = new Date();
            targetDate.setDate(targetDate.getDate() + days);

            function updateTimer() {
                const now = new Date();
                const diff = targetDate - now;

                const daysElements = {
                    first: document.getElementById("timer-days-1"),
                    second: document.getElementById("timer-days-2")
                };
                const hoursElements = {
                    first: document.getElementById("timer-hours-1"),
                    second: document.getElementById("timer-hours-2")
                };
                const minutesElements = {
                    first: document.getElementById("timer-minutes-1"),
                    second: document.getElementById("timer-minutes-2")
                };
                const secondsElements = {
                    first: document.getElementById("timer-seconds-1"),
                    second: document.getElementById("timer-seconds-2")
                };

                if (diff <= 0) {
                    [daysElements, hoursElements, minutesElements, secondsElements].forEach(el => {
                        el.first.textContent = "0";
                        el.second.textContent = "0";
                    });
                    clearInterval(interval);
                    return;
                }

                const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                const h = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const m = Math.floor((diff / (1000 * 60)) % 60);
                const s = Math.floor((diff / 1000) % 60);

                function updateDigits(element, value) {
                    const padded = value.toString().padStart(2, "0");
                    element.first.textContent = padded[0];
                    element.second.textContent = padded[1];
                }

                updateDigits(daysElements, d);
                updateDigits(hoursElements, h);
                updateDigits(minutesElements, m);
                updateDigits(secondsElements, s);
            }

            updateTimer();
            const interval = setInterval(updateTimer, 1000);
        }

        startTimer(22);
    });

    document.getElementById('subscribeForm').addEventListener('submit', function (event) {
        event.preventDefault();
        if (document.getElementById('subscribeEmail').checkValidity()) {
            document.getElementById('subscribeSuccess').style.display = 'block';
            setTimeout(function () {
                document.getElementById('subscribeSuccess').style.display = 'none';
            }, 5000);
            document.getElementById('subscribeEmail').value = '';
        }
    });
}
// ===== End of 12.1. Coming Soon Section =====