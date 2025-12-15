const initSlider = () => {
    const imagelist = document.querySelector(".slider-wrapper .image-list");
    const slideButtons = document.querySelectorAll(".slider-wrapper .slide-button");
    const scrollbarThumbs = document.querySelectorAll(".service-container .scrollbar-thumb"); // Select all scrollbar thumb buttons
    const imageItems = imagelist.querySelectorAll(".image-item");
    const maxScrollLeft = imagelist.scrollWidth - imagelist.clientWidth;
    const imageWidth = imagelist.scrollWidth / imageItems.length;

    // Scroll to the corresponding image when clicking a scrollbar thumb button
    scrollbarThumbs.forEach((thumb, index) => {
        thumb.addEventListener("click", () => {
            const scrollPosition = index * imageWidth;
            imagelist.scrollTo({
                left: scrollPosition,
                behavior: "smooth"
            });

            // Update active state on scrollbar thumb buttons
            scrollbarThumbs.forEach(t => t.classList.remove("active"));
            thumb.classList.add("active");
        });
    });

    // Slide images using the prev/next buttons
    slideButtons.forEach(button => {
        button.addEventListener("click", () => {
            const direction = button.id === "prev-slide" ? -1 : 1;
            const scrollAmount = imagelist.clientWidth * direction;
            imagelist.scrollBy({ left: scrollAmount, behavior: "smooth" });
        });
    });

    // Function to update the active scrollbar thumb button based on scroll position
    const updateActiveThumb = () => {
        const currentScroll = imagelist.scrollLeft;
        const index = Math.round(currentScroll / imageWidth);
        scrollbarThumbs.forEach(t => t.classList.remove("active"));
        scrollbarThumbs[index].classList.add("active");
    };

    // Update the active thumb on image scroll
    imagelist.addEventListener("scroll", () => {
        updateActiveThumb();
    });

    // Initialize the first scrollbar thumb as active
    scrollbarThumbs[0].classList.add("active");
};

window.addEventListener("load", initSlider);
