document.addEventListener('DOMContentLoaded', function () {
    const calendarIcon = document.getElementById('calendarIcon');
    const calendarPopup = document.getElementById('calendarPopup');
    const calendar = document.getElementById('calendar');

    // Initialize Flatpickr on the calendar div
    flatpickr(calendar, {
        inline: true,
        onChange: function (selectedDates) {
            if (selectedDates.length > 0) {
                window.location.href = './pages/contact.html'; // Redirect to appointment page after date selection
                calendarPopup.style.display = 'none'; // Hide calendar after selecting a date
            }
        }
    });

    // Function to toggle the calendar display
    function toggleCalendarDisplay() {
        calendarPopup.style.display = (calendarPopup.style.display === 'block') ? 'none' : 'block';
    }

    // Add double-click event listener for calendar icon
    calendarIcon.addEventListener('dblclick', function (event) {
        toggleCalendarDisplay();
        event.preventDefault(); // Prevent default behavior on double-click
    });

    // Hide calendar when clicking outside the calendar popup
    document.addEventListener('click', function (event) {
        if (!calendarIcon.contains(event.target) && !calendarPopup.contains(event.target)) {
            calendarPopup.style.display = 'none';
        }
    });
});
