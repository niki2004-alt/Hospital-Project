document.addEventListener("DOMContentLoaded", function () {
    const imageList = document.querySelectorAll(".image-list .image-link");
    const scrollbarTrack = document.getElementById("scrollbarTrack");
    const imageListContainer = document.querySelector(".image-list");

    // Remove existing scrollbar buttons if any (for repeated calls)
    scrollbarTrack.innerHTML = '';

    // Generate scrollbar buttons based on the number of images
    imageList.forEach((image, index) => {
        const button = document.createElement("button");
        button.type = "button";
        button.classLisdocument.addEventListener("DOMContentLoaded", function () {
            const imageList = document.querySelectorAll(".image-list .image-link");
            const scrollbarTrack = document.getElementById("scrollbarTrack");
            const imageListContainer = document.querySelector(".image-list");
        
            // Check the number of images
            console.log(`Number of images: ${imageList.length}`);
        
            // Remove existing scrollbar buttons if any (for repeated calls)
            scrollbarTrack.innerHTML = '';
        
            // Generate scrollbar buttons based on the number of images
            imageList.forEach((image, index) => {
                const button = document.createElement("button");
                button.type = "button";
                button.classList.add("scrollbar-thumb");
                button.setAttribute("data-slide", index);
                button.setAttribute("aria-label", `Slide ${index + 1}`);
                if (index === 0) button.classList.add("active"); // Mark first as active
                scrollbarTrack.appendChild(button);
        
                // Button click event to move to the corresponding slide
                button.addEventListener("click", () => {
                    scrollToSlide(index);
                    updateActiveButton(index);
                });
            });
        
            function scrollToSlide(slideIndex) {
                // Calculate the left offset of the desired slide
                const targetImage = imageList[slideIndex];
                const offsetLeft = targetImage.offsetLeft;
        
                // Scroll the container to the position of the target image
                imageListContainer.scrollLeft = offsetLeft;
            }
        
            function updateActiveButton(activeIndex) {
                document.querySelectorAll(".scrollbar-thumb").forEach((btn, idx) => {
                    btn.classList.toggle("active", idx === activeIndex);
                });
            }
        });
        t.add("scrollbar-thumb");
        button.setAttribute("data-slide", index);
        button.setAttribute("aria-label", `Slide ${index + 1}`);
        if (index === 0) button.classList.add("active"); // Mark first as active
        scrollbarTrack.appendChild(button);

        // Button click event to move to the corresponding slide
        button.addEventListener("click", () => {
            scrollToSlide(index);
            updateActiveButton(index);
        });
    });

    function scrollToSlide(slideIndex) {
        // Calculate the left offset of the desired slide
        const targetImage = imageList[slideIndex];
        const offsetLeft = targetImage.offsetLeft;

        // Scroll the container to the position of the target image
        imageListContainer.scrollLeft = offsetLeft;
    }

    function updateActiveButton(activeIndex) {
        document.querySelectorAll(".scrollbar-thumb").forEach((btn, idx) => {
            btn.classList.toggle("active", idx === activeIndex);
        });
    }
});
