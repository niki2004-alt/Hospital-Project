   

    // Service names stored in an array with their corresponding URLs
    const services = [
        { name: "Cardiologists", url: "./pages/service.html" },
        { name: "General Physicians", url: "./pages/service.html" },
        { name: "Pediatrics", url: "./pages/service.html" },
        // Add more services with URLs as objects here
    ];

    // Function to search and redirect to the relevant page
    document.getElementById('search').addEventListener('click', function(event) {
        event.preventDefault(); // Prevent form submission
        const query = document.getElementById('search-bar').value.toLowerCase();

        // Find the service that matches the search query
        const matchedService = services.find(service =>
            service.name.toLowerCase() === query // Exact match
        );

        // If a match is found, redirect to the corresponding page
        if (matchedService) {
            window.location.href = matchedService.url;
        } else {
            alert('No service found. Please check your search term.'); // Optional: show an alert
        }
    });

            