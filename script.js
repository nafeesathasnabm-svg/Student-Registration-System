$(document).ready(function () {

    // Form submission
    $("#registrationForm").submit(function (event) {

        let name = $("#fullname").val().trim();

        // Check student name
        if (name.length < 3) {
            alert("Please enter a valid name with at least 3 characters.");
            event.preventDefault();
            return;
        }

        // Check phone number
        let phone = $("input[name='phone']").val();

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Please enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        // Confirmation message
        let confirmation = confirm(
            "Are you sure you want to submit your registration?"
        );

        if (!confirmation) {
            event.preventDefault();
        }

    });

    // Highlight input fields when selected
    $("input, textarea, select").focus(function () {
        $(this).css("background-color", "#f0f3ff");
    });

    $("input, textarea, select").blur(function () {
        $(this).css("background-color", "white");
    });

});