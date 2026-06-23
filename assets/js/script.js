document.addEventListener("DOMContentLoaded", function () {
    var form = document.querySelector(".appointment-form");
    var backToTop = document.querySelector(".back-to-top");

    if ("IntersectionObserver" in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15
        });

        document.querySelectorAll(".fade-in").forEach(function (element) {
            observer.observe(element);
        });
    } else {
        document.querySelectorAll(".fade-in").forEach(function (element) {
            element.classList.add("visible");
        });
    }

    if (form) {
        var appointmentTimeField = form.querySelector("#appointment_time");
        var nameField = form.querySelector("#name");
        var mobileField = form.querySelector("#mobile");
        var emailField = form.querySelector("#email");

        if (appointmentTimeField) {
            appointmentTimeField.setAttribute("min", new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 16));
        }

        if (nameField) {
            nameField.addEventListener("input", function () {
                nameField.value = nameField.value.replace(/[^A-Za-z .]/g, "").replace(/\s{2,}/g, " ").slice(0, 60);
            });
        }

        if (mobileField) {
            mobileField.addEventListener("input", function () {
                mobileField.value = mobileField.value.replace(/\D/g, "").slice(0, 10);
            });
        }

        if (emailField) {
            emailField.addEventListener("input", function () {
                emailField.value = emailField.value.replace(/\s/g, "").slice(0, 120);
            });
        }

        form.addEventListener("submit", function (event) {
            var requiredFields = form.querySelectorAll("[required]");
            var email = form.querySelector("#email");
            var mobile = form.querySelector("#mobile");
            var name = form.querySelector("#name");
            var specialty = form.querySelector("#specialty");
            var appointmentTime = form.querySelector("#appointment_time");
            var hasError = false;
            var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            var namePattern = /^[A-Za-z .]{2,60}$/;

            var setError = function (field, message) {
                var errorMessage = field.parentNode.querySelector(".field-message");

                field.classList.add("field-error");
                field.setAttribute("aria-invalid", "true");

                if (!errorMessage) {
                    errorMessage = document.createElement("span");
                    errorMessage.className = "field-message";
                    field.parentNode.appendChild(errorMessage);
                }

                errorMessage.textContent = message;
                hasError = true;
            };

            var clearError = function (field) {
                var errorMessage = field.parentNode.querySelector(".field-message");

                field.classList.remove("field-error");
                field.removeAttribute("aria-invalid");

                if (errorMessage) {
                    errorMessage.textContent = "";
                }
            };

            var isValidPhone = function (value) {
                return /^[6-9][0-9]{9}$/.test(value);
            };

            requiredFields.forEach(function (field) {
                clearError(field);
            });

            if (name && !name.value.trim()) {
                setError(name, "Please enter your name.");
            } else if (name && !namePattern.test(name.value.trim())) {
                setError(name, "Please use letters and spaces only.");
            }

            if (mobile && !mobile.value.trim()) {
                setError(mobile, "Please enter your phone number.");
            } else if (mobile && !isValidPhone(mobile.value.trim())) {
                setError(mobile, "Please enter a valid 10-digit phone number.");
            }

            if (email && !email.value.trim()) {
                setError(email, "Please enter your email address.");
            } else if (email && !emailPattern.test(email.value.trim())) {
                setError(email, "Please enter a valid email address.");
            }

            if (specialty && !specialty.value.trim()) {
                setError(specialty, "Please choose a specialty.");
            }

            if (appointmentTime && !appointmentTime.value.trim()) {
                setError(appointmentTime, "Please select a date and time.");
            } else if (appointmentTime && Number.isNaN(new Date(appointmentTime.value).getTime())) {
                setError(appointmentTime, "Please select a valid date and time.");
            } else if (appointmentTime && new Date(appointmentTime.value).getTime() < Date.now() - 60000) {
                setError(appointmentTime, "Please select a future date and time.");
            }

            if (hasError) {
                event.preventDefault();
            }
        });
    }

    if (backToTop) {
        var toggleBackToTop = function () {
            backToTop.classList.toggle("visible", window.scrollY > 320);
        };

        toggleBackToTop();
        window.addEventListener("scroll", toggleBackToTop, { passive: true });

        backToTop.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    }
});
