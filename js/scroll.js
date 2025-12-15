document.querySelectorAll('.news-card').forEach((card, index) => {
    card.addEventListener('dblclick', () => {
        // Define URLs for each card's destination
        const urls = [
            'news-page1.html',  // URL for the first card
            'news-page2.html',  // URL for the second card
            'news-page3.html',  // URL for the third card
            'news-page4.html'   // URL for the fourth card
        ];

        // Redirect to the corresponding URL
        window.location.href = urls[index];
    });
});



