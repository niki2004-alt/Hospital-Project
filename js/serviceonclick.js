document.querySelectorAll('.image-link').forEach(function(link) {
    link.addEventListener('dblclick', function(event) {
        event.preventDefault();  // Prevent default single-click action
        window.location.href = this.href;  // Navigate to the "about.html" page on double-click
    });
});
