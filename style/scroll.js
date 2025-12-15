document.querySelectorAll('.news-card').forEach((card, index) => {
    card.addEventListener('dblclick', () => {
        // Define URLs for each card's destination
        const urls = [
            './pages/NewsNEvents.html',  // URL for the first card
            './pages/NewsNEvents.html',  // URL for the second card
            './pages/NewsNEvents.html',  // URL for the third card
            './pages/NewsNEvents.html'   // URL for the fourth card
        ];

        // Redirect to the corresponding URL
        window.location.href = urls[index];
    });
});



