
<script>
    // Autoplay
    const myCarousel = document.querySelector('#portfolioCarousel');
    const carousel = new bootstrap.Carousel(myCarousel, {
        interval: 3000,
        ride: 'carousel',
        pause: false,
        wrap: true
    });

    // Thumbnails
    function jumpToSlide(index) {
        carousel.to(index);
    }

    // Toggle View
    const toggleBtn = document.getElementById('toggleViewBtn');
    const carouselContainer = document.querySelector('#portfolioCarousel');
    const gridGallery = document.querySelector('.grid-gallery');

    toggleBtn.addEventListener('click', () => {
        carouselContainer.classList.toggle('d-none');
        gridGallery.classList.toggle('d-none');
        toggleBtn.textContent = carouselContainer.classList.contains('d-none') ? 'Switch to Carousel View' : 'Switch to Grid View';
    });
</script>
<script>
    document.querySelectorAll('.navbar-collapse .nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            const navbarToggler = document.querySelector('.navbar-toggler');
            if (window.innerWidth < 992 && navbarToggler.offsetParent !== null) {
                navbarToggler.click(); // trigger collapse
            }
        });
    });
</script>
<script>
    const tabs = document.querySelectorAll(".tab");
    const panels = document.querySelectorAll(".tab-panel");

    tabs.forEach((tab) => {
        tab.addEventListener("click", () => {
            tabs.forEach((t) => t.classList.remove("active"));
            tab.classList.add("active");

            panels.forEach((p) => {
                if (p.classList.contains("active")) {
                    // Collapse current active panel
                    p.style.height = p.scrollHeight + "px"; // Set current height
                    requestAnimationFrame(() => {
                        p.style.height = "0px"; // Animate to 0
                    });
                    p.classList.remove("active");
                }
            });

            const target = tab.getAttribute("data-tab");
            const targetPanel = document.querySelector(`.tab-panel[data-tab="${target}"]`);

            // Expand new panel
            targetPanel.classList.add("active");
            targetPanel.style.height = "0px"; // Start from 0
            requestAnimationFrame(() => {
                targetPanel.style.height = targetPanel.scrollHeight + "px"; // Animate to full height
            });

            // Remove inline height after animation ends
            targetPanel.addEventListener(
                "transitionend",
                () => {
                    if (targetPanel.classList.contains("active")) {
                        targetPanel.style.height = "auto";
                    }
                },
                { once: true }
            );
        });
    });

</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const items = document.querySelectorAll(".carousels-items");
        const total = items.length;
        const slideWidth = 320;
        let positions = [];

        // Initial positions
        items.forEach((item, i) => {
            positions[i] = i * slideWidth;
            item.style.transform = `translateX(${positions[i]}px)`;
            item.style.opacity = i === 0 ? "1" : "0";
        });

        function moveSlides() {
            // 1️⃣ Teleport slides that are out of view to the rightmost position
            items.forEach((item, i) => {
                if (positions[i] <= -slideWidth) {
                    positions[i] = (total - 1) * slideWidth;
                    item.style.transition = "none";
                    item.style.transform = `translateX(${positions[i]}px)`;
                    item.style.opacity = "0";
                }
            });

            // 2️⃣ Animate slides to the left + fade out previous
            setTimeout(() => {
                items.forEach((item, i) => {
                    positions[i] -= slideWidth;
                    item.style.transition = "transform 0.6s ease, opacity 0.6s ease";
                    item.style.transform = `translateX(${positions[i]}px)`;

                    if (positions[i] === 0) {
                        // Fade in the active image
                        item.style.opacity = "1";
                        item.style.zIndex = "2";
                        item.style.transform += " scale(1)";
                    } else {
                        // Fade out others
                        item.style.opacity = "0";
                        item.style.zIndex = "1";
                        item.style.transform += " scale(0.8)";
                    }
                });
            }, 20);
        }

        setInterval(moveSlides, 4000);
        document.querySelector(".next").addEventListener("click", moveSlides);
        document.querySelector(".prev").addEventListener("click", moveSlides);
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const items = document.querySelectorAll(".carousels-item");
        const total = items.length;
        const slideWidth = 320;
        let positions = [];

        // Initial positions
        items.forEach((item, i) => {
            positions[i] = i * slideWidth;
            item.style.transform = `translateX(${positions[i]}px)`;
            item.style.opacity = i === 0 ? "1" : "0";
        });

        function moveSlides() {
            // 1️⃣ Teleport slides that are out of view to the rightmost position
            items.forEach((item, i) => {
                if (positions[i] <= -slideWidth) {
                    positions[i] = (total - 1) * slideWidth;
                    item.style.transition = "none";
                    item.style.transform = `translateX(${positions[i]}px)`;
                    item.style.opacity = "0";
                }
            });

            // 2️⃣ Animate slides to the left + fade out previous
            setTimeout(() => {
                items.forEach((item, i) => {
                    positions[i] -= slideWidth;
                    item.style.transition = "transform 0.8s ease, opacity 0.8s ease";
                    item.style.transform = `translateX(${positions[i]}px)`;

                    if (positions[i] === 0) {
                        // Fade in the active image
                        item.style.opacity = "1";
                        item.style.zIndex = "2";
                        item.style.transform += " scale(1)";
                    } else {
                        // Fade out others
                        item.style.opacity = "0";
                        item.style.zIndex = "1";
                        item.style.transform += " scale(0.8)";
                    }
                });
            }, 20);
        }

        setInterval(moveSlides, 4000);
        document.querySelector(".next").addEventListener("click", moveSlides);
        document.querySelector(".prev").addEventListener("click", moveSlides);
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const buttons = document.querySelectorAll(".learn-more-btn");
        const cards = document.querySelectorAll(".service-card");

        let activeIndex = null;

        buttons.forEach((btn, index) => {
            btn.addEventListener("click", function (e) {
                e.preventDefault();
                e.stopPropagation(); // Prevent the document click handler from firing

                // Toggle selection
                if (activeIndex === index) {
                    clearBlur();
                } else {
                    activeIndex = index;
                    cards.forEach((card, i) => {
                        if (i !== index) {
                            card.classList.add("blurred");
                        } else {
                            card.classList.remove("blurred");
                        }
                    });
                }
            });
        });

        // Reset blur when clicking outside any service card
        document.addEventListener("click", function (e) {
            if (activeIndex !== null) {
                const selectedCard = cards[activeIndex];
                if (!selectedCard.contains(e.target)) {
                    clearBlur();
                }
            }
        });

        // Clear function
        function clearBlur() {
            cards.forEach(card => card.classList.remove("blurred"));
            activeIndex = null;
        }
    });
</script>


