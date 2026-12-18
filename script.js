$(function () {
    const $form = $("#registrationForm");
    if (!$form.length) return;

    // "Above 18" means the applicant must have completed 19 years.
    const today = new Date();
    const latestAllowedDOB = new Date(today.getFullYear() - 19, today.getMonth(), today.getDate());
    const yyyy = latestAllowedDOB.getFullYear();
    const mm = String(latestAllowedDOB.getMonth() + 1).padStart(2, "0");
    const dd = String(latestAllowedDOB.getDate()).padStart(2, "0");
    $("#dob").attr("max", `${yyyy}-${mm}-${dd}`);

    // Keep only digits and allow a maximum of 10 digits.
    $("#phone").on("input", function () {
        this.value = this.value.replace(/\D/g, "").slice(0, 10);
    });

    function showError($field, message) {
        $("#formMessage").text(message);
        $field.trigger("focus");
    }

    $form.on("submit", function (event) {
        const requiredFields = [
            ["#full_name", "Please enter your full name."],
            ["#email", "Please enter your email address."],
            ["#phone", "Please enter your mobile number."],
            ["#dob", "Please select your date of birth."],
            ["#gender", "Please select your gender."],
            ["#course", "Please select a course / programme."],
            ["#address", "Please enter your address."]
        ];

        for (const [selector, message] of requiredFields) {
            const $field = $(selector);
            if (!$field.val() || !$field.val().toString().trim()) {
                event.preventDefault();
                showError($field, message);
                return;
            }
        }

        const email = $("#email").val().trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
        if (!emailPattern.test(email)) {
            event.preventDefault();
            showError($("#email"), "Please enter a valid email address (example: name@gmail.com).");
            return;
        }

        const phone = $("#phone").val().trim();
        if (!/^\d{10}$/.test(phone)) {
            event.preventDefault();
            showError($("#phone"), "Mobile number must contain exactly 10 digits.");
            return;
        }

        const dobValue = $("#dob").val();
        const birthDate = new Date(dobValue + "T00:00:00");
        const currentDate = new Date();
        const minimumBirthDate = new Date(
            currentDate.getFullYear() - 19,
            currentDate.getMonth(),
            currentDate.getDate()
        );

        if (Number.isNaN(birthDate.getTime()) || birthDate > minimumBirthDate) {
            event.preventDefault();
            showError($("#dob"), "Applicant must be above 18 years old. Please enter a valid date of birth.");
            return;
        }

        if (!$("#declaration").is(":checked")) {
            event.preventDefault();
            showError($("#declaration"), "Please accept the declaration before submitting.");
            return;
        }

        $("#formMessage").text("");
    });

    $("input, select, textarea").on("input change", function () {
        $("#formMessage").text("");
    });
});
