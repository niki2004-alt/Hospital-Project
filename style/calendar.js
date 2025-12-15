document.addEventListener('DOMContentLoaded', function () {
    const calendarIcon = document.getElementById('calendarIcon');
    const calendarPopup = document.getElementById('calendarPopup');
    const calendar = document.getElementById('calendar');
    let touchCounter = 0;
    let touchTimeout;

    // Initialize Flatpickr on the calendar div
    flatpickr(calendar, {
        inline: true,
        onChange: function (selectedDates) {
            if (selectedDates.length > 0) {
                window.location.href = './pages/contact.html'; // Redirect to appointment page after date selection
                calendarPopup.style.display = 'none'; // Hide calendar after selecting a date
                touchCounter = 0; // Reset touch counter
                clearTimeout(touchTimeout); // Clear any pending timeout
            }
        }
    });

    // Function to toggle the calendar display
    function toggleCalendarDisplay() {
        calendarPopup.style.display = (calendarPopup.style.display === 'block') ? 'none' : 'block';
    }

    // Double-tap detection for mobile devices
    calendarIcon.addEventListener('touchend', function (event) {
        touchCounter++;
        clearTimeout(touchTimeout); // Clear previous timeout

        if (touchCounter === 2) {
            toggleCalendarDisplay(); // Toggle calendar popup
            touchCounter = 0; // Reset counter after double-tap
        } else {
            // Reset counter if no double-tap within 300ms
            touchTimeout = setTimeout(() => {
                touchCounter = 0;
            }, 300);
        }
        event.preventDefault(); // Prevent default behavior on touch
    });

    // Show calendar popup on mouse enter for desktop
    calendarIcon.addEventListener('mouseenter', function () {
        calendarPopup.style.display = 'block';
    });

    // Hide calendar when mouse leaves icon and popup area
    function hideCalendarIfNotHovered() {
        if (!calendarIcon.matches(':hover') && !calendarPopup.matches(':hover')) {
            calendarPopup.style.display = 'none';
        }
    }

    // Attach hide events for desktop usage
    calendarIcon.addEventListener('mouseleave', hideCalendarIfNotHovered);
    calendarPopup.addEventListener('mouseleave', hideCalendarIfNotHovered);
});