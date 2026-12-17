$(document).ready(function () {

    const $button = $("#registrationForm button[type='submit']");

    // Highlight the label of the active field
    $("input, textarea, select")
        .on("focus", function () { $(this).closest(".form-group").addClass("focused"); })
        .on("blur", function () { $(this).closest(".form-group").removeClass("focused"); });

    // Phone number: digits only, maximum 10
    $("#phone").on("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
    });

    // Date of birth cannot be in the future (local date)
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    $("#dob").attr("max", now.toISOString().slice(0, 10));

    // Show progress while submitting
    $("#registrationForm").on("submit", function () {
        $button.prop("disabled", true).find("span").text("Submitting...");
    });

    // Reset the button if the user returns with the Back button
    $(window).on("pageshow", function () {
        $button.prop("disabled", false).find("span").text("Submit Registration");
    });

});
