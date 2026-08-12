(function () {
    "use strict";

    console.log("[appointment-form] appointment-form.js loaded");

    var EMAILJS_CONFIG = {
        publicKey: "Riq256o1JEu8yHzcv",
        serviceId: "service_zfnwjxf",
        templateId: "template_sytiffa"
    };

    var ERROR_MESSAGE = "Sorry, we could not send your appointment request right now. Please try again or call the clinic to book your appointment.";
    var EMAILJS_UNAVAILABLE_MESSAGE = "The appointment form could not load the email service. Please refresh the page or call the clinic to book your appointment.";
    var SUBMIT_LABEL = "Submit";
    var SENDING_LABEL = "Sending...";

    document.addEventListener("DOMContentLoaded", function () {
        console.log("[appointment-form] DOMContentLoaded");
        console.log("[appointment-form] typeof emailjs:", typeof emailjs);

        var form = document.getElementById("appointmentForm");
        var submitButton = document.getElementById("appointmentSubmitBtn");

        if (!form || !submitButton) {
            console.error("[appointment-form] #appointmentForm or #appointmentSubmitBtn not found");
            return;
        }

        form.removeAttribute("action");
        form.removeAttribute("method");

        if (typeof emailjs !== "undefined") {
            emailjs.init({
                publicKey: EMAILJS_CONFIG.publicKey
            });
        }

        var appointmentTimeField = form.querySelector("#appointment_time");
        var nameField = form.querySelector("#name");
        var mobileField = form.querySelector("#mobile");
        var emailField = form.querySelector("#email");
        var formFeedback = createFormFeedback(form);
        var isSending = false;

        if (appointmentTimeField) {
            appointmentTimeField.setAttribute(
                "min",
                new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 16)
            );
        }

        if (nameField) {
            nameField.addEventListener("input", function () {
                nameField.value = nameField.value.replace(/[^A-Za-z .]/g, "").replace(/\s{2,}/g, " ").slice(0, 60);
                clearError(nameField);
            });
        }

        if (mobileField) {
            mobileField.addEventListener("input", function () {
                mobileField.value = mobileField.value.replace(/\D/g, "").slice(0, 10);
                clearError(mobileField);
            });
        }

        if (emailField) {
            emailField.addEventListener("input", function () {
                emailField.value = emailField.value.replace(/\s/g, "").slice(0, 120);
                clearError(emailField);
            });
        }

        form.querySelectorAll("#specialty, #appointment_time").forEach(function (field) {
            field.addEventListener("change", function () {
                clearError(field);
            });
        });

        submitButton.addEventListener("click", function () {
            console.log("[appointment-form] Submit button clicked");
        });

        form.addEventListener("submit", function (event) {
            event.preventDefault();
            handleFormSubmit(form, submitButton, formFeedback, function () {
                return isSending;
            }, function (value) {
                isSending = value;
            });
        });
    });

    function handleFormSubmit(form, submitButton, formFeedback, getIsSending, setIsSending) {
        if (getIsSending()) {
            return;
        }

        clearFormFeedback(formFeedback);

        if (!validateForm(form)) {
            var firstError = form.querySelector(".field-error");
            if (firstError) {
                firstError.focus();
            }
            return;
        }

        if (typeof emailjs === "undefined") {
            showFormFeedback(formFeedback, EMAILJS_UNAVAILABLE_MESSAGE, true);
            return;
        }

        var templateParams = getTemplateParams(form);

        console.log("[appointment-form] EmailJS payload:", templateParams);
        console.log("[appointment-form] EmailJS request starting", {
            serviceId: EMAILJS_CONFIG.serviceId,
            templateId: EMAILJS_CONFIG.templateId
        });

        setIsSending(true);
        setSubmitLoading(submitButton, true);

        emailjs
            .send(EMAILJS_CONFIG.serviceId, EMAILJS_CONFIG.templateId, templateParams, {
                publicKey: EMAILJS_CONFIG.publicKey
            })
            .then(function () {
                window.location.replace(resolveThankYouUrl(form));
            })
            .catch(function () {
                showFormFeedback(formFeedback, ERROR_MESSAGE, true);
            })
            .finally(function () {
                setIsSending(false);
                setSubmitLoading(submitButton, false);
            });
    }

    function resolveThankYouUrl(form) {
        var fromForm = form.getAttribute("data-thank-you-url");

        if (fromForm) {
            return fromForm;
        }

        if (window.SITE_THANK_YOU_URL) {
            return window.SITE_THANK_YOU_URL;
        }

        var path = window.location.pathname.replace(/\/+$/, "");

        if (/\/cardiologist-in-chennai$/i.test(path)) {
            return path + "/thank-you";
        }

        var base = path.substring(0, path.lastIndexOf("/") + 1);
        return base + "cardiologist-in-chennai/thank-you";
    }

    function createFormFeedback(form) {
        var feedback = document.createElement("p");
        feedback.className = "form-note";
        feedback.setAttribute("role", "status");
        feedback.setAttribute("aria-live", "polite");
        feedback.hidden = true;

        var formNote = form.querySelector(".form-note");

        if (formNote) {
            form.insertBefore(feedback, formNote);
        } else {
            form.appendChild(feedback);
        }

        return feedback;
    }

    function clearFormFeedback(feedback) {
        feedback.hidden = true;
        feedback.textContent = "";
        feedback.className = "form-note";
    }

    function showFormFeedback(feedback, message, isError) {
        feedback.textContent = message;
        feedback.hidden = false;
        feedback.className = isError ? "form-note field-message" : "form-note";
    }

    function setSubmitLoading(button, isLoading) {
        if (!button) {
            return;
        }

        button.disabled = isLoading;
        button.textContent = isLoading ? SENDING_LABEL : SUBMIT_LABEL;
        button.setAttribute("aria-busy", isLoading ? "true" : "false");
    }

    function getTemplateParams(form) {
        return {
            name: form.querySelector("#name").value.trim(),
            mobile: form.querySelector("#mobile").value.trim(),
            email: form.querySelector("#email").value.trim(),
            specialty: form.querySelector("#specialty").value,
            appointment_time: form.querySelector("#appointment_time").value
        };
    }

    function validateForm(form) {
        var requiredFields = form.querySelectorAll("[required]");
        var email = form.querySelector("#email");
        var mobile = form.querySelector("#mobile");
        var name = form.querySelector("#name");
        var specialty = form.querySelector("#specialty");
        var appointmentTime = form.querySelector("#appointment_time");
        var hasError = false;
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        var namePattern = /^[A-Za-z .]{2,60}$/;

        requiredFields.forEach(function (field) {
            clearError(field);
        });

        if (name && !name.value.trim()) {
            setError(name, "Please enter your name.");
            hasError = true;
        } else if (name && !namePattern.test(name.value.trim())) {
            setError(name, "Please use letters and spaces only.");
            hasError = true;
        }

        if (mobile && !mobile.value.trim()) {
            setError(mobile, "Please enter your phone number.");
            hasError = true;
        } else if (mobile && !/^[6-9][0-9]{9}$/.test(mobile.value.trim())) {
            setError(mobile, "Please enter a valid 10-digit phone number.");
            hasError = true;
        }

        if (email && !email.value.trim()) {
            setError(email, "Please enter your email address.");
            hasError = true;
        } else if (email && !emailPattern.test(email.value.trim())) {
            setError(email, "Please enter a valid email address.");
            hasError = true;
        }

        if (specialty && !specialty.value.trim()) {
            setError(specialty, "Please choose a specialty.");
            hasError = true;
        }

        if (appointmentTime && !appointmentTime.value.trim()) {
            setError(appointmentTime, "Please select a date and time.");
            hasError = true;
        } else if (appointmentTime && Number.isNaN(new Date(appointmentTime.value).getTime())) {
            setError(appointmentTime, "Please select a valid date and time.");
            hasError = true;
        } else if (appointmentTime && new Date(appointmentTime.value).getTime() < Date.now() - 60000) {
            setError(appointmentTime, "Please select a future date and time.");
            hasError = true;
        }

        return !hasError;
    }

    function setError(field, message) {
        var errorMessage = field.parentNode.querySelector(".field-message");

        field.classList.add("field-error");
        field.setAttribute("aria-invalid", "true");

        if (!errorMessage) {
            errorMessage = document.createElement("span");
            errorMessage.className = "field-message";
            field.parentNode.appendChild(errorMessage);
        }

        errorMessage.textContent = message;
    }

    function clearError(field) {
        var errorMessage = field.parentNode.querySelector(".field-message");

        field.classList.remove("field-error");
        field.removeAttribute("aria-invalid");

        if (errorMessage) {
            errorMessage.textContent = "";
        }
    }
})();
