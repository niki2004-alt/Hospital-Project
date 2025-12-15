document.addEventListener("DOMContentLoaded", function () {
    // Select the main service image
    const serviceImage = document.getElementById("service");

    // Select all sub-images
    const subImages = document.querySelectorAll(".sub-images .sub-img");

    // Add double-click event to each sub-image
    subImages.forEach((subImage) => {
        subImage.addEventListener("dblclick", function () {
            // Swap the `src` attributes of the service image and the clicked sub-image
            const tempSrc = serviceImage.src;
            serviceImage.src = subImage.src;
            subImage.src = tempSrc;
        });
    });
});
