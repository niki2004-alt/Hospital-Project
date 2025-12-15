imageList.forEach((image, index) => {
    const button = document.createElement("button");
    button.type = "button";
    button.classList.add("scrollbar-thumb");
    button.setAttribute("data-slide", index);
    button.setAttribute("aria-label", `Slide ${index + 1}`);
    if (index === 0) button.classList.add("active"); // Mark first as active
    scrollbarTrack.appendChild(button);
});
1