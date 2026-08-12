document.addEventListener("DOMContentLoaded", function () {
    var backToTop = document.querySelector(".back-to-top");
    var siteHeader = document.getElementById("siteHeader");
    var whatsappWidget = document.getElementById("whatsappWidget");
    var whatsappChat = document.getElementById("whatsappChat");
    var whatsappFab = whatsappWidget ? whatsappWidget.querySelector(".whatsapp-fab") : null;
    var whatsappClose = whatsappWidget ? whatsappWidget.querySelector(".whatsapp-chat-close") : null;

    if (siteHeader) {
        var syncHeaderOffset = function () {
            document.body.style.paddingTop = siteHeader.offsetHeight + "px";
        };

        var syncScrolledState = function () {
            siteHeader.classList.toggle("is-scrolled", window.scrollY > 8);
        };

        syncHeaderOffset();
        syncScrolledState();
        window.addEventListener("scroll", syncScrolledState, { passive: true });
        window.addEventListener("resize", syncHeaderOffset);
    }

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

    var setWhatsAppOpen = function (isOpen) {
        if (!whatsappWidget || !whatsappFab || !whatsappChat) {
            return;
        }

        whatsappWidget.classList.toggle("is-open", isOpen);
        whatsappFab.setAttribute("aria-expanded", isOpen ? "true" : "false");
        whatsappChat.setAttribute("aria-hidden", isOpen ? "false" : "true");
    };

    if (whatsappFab) {
        whatsappFab.addEventListener("click", function () {
            setWhatsAppOpen(!whatsappWidget.classList.contains("is-open"));
        });
    }

    if (whatsappClose) {
        whatsappClose.addEventListener("click", function () {
            setWhatsAppOpen(false);
        });
    }

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            setWhatsAppOpen(false);
        }
    });

    document.addEventListener("click", function (event) {
        if (!whatsappWidget || !whatsappWidget.classList.contains("is-open")) {
            return;
        }

        if (!whatsappWidget.contains(event.target)) {
            setWhatsAppOpen(false);
        }
    });

    var onScroll = function () {
        if (backToTop) {
            backToTop.classList.toggle("visible", window.scrollY > 320);
        }
    };

    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });

    if (backToTop) {
        backToTop.addEventListener("click", function () {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    }
});
