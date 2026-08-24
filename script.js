$(function () {
    // Mark the selected public navigation link.
    $('.nav-link').on('click', function () {
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
    });

    // Scroll smoothly to page sections linked with a hash.
    $('a[href^="#"]').on('click', function (event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').animate({ scrollTop: target.offset().top - 70 }, 550);
        }
    });

    // Ask for confirmation before following admin delete links.
    $(document).on('click', '[data-confirm-delete]', function (event) {
        if (!window.confirm($(this).data('confirm-delete'))) {
            event.preventDefault();
        }
    });

    // Validate the contact form before it is submitted.
    $('.needs-validation').on('submit', function (event) {
        var form = $(this);
        var email = form.find('#email').val().trim();
        var emailIsValid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

        form.find('#email').toggleClass('is-invalid', !emailIsValid).toggleClass('is-valid', emailIsValid);
        form.find('input[required], textarea[required]').each(function () {
            var field = $(this);
            field.toggleClass('is-invalid', !field.val().trim());
        });

        if (!this.checkValidity() || !emailIsValid) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.addClass('was-validated');
    });

    // Create one reusable scroll-to-top button for every page.
    var scrollTopButton = $('<button>', {
        type: 'button',
        class: 'scroll-top-button',
        'aria-label': 'Scroll to top',
        title: 'Scroll to top',
        html: '<i class="bi bi-arrow-up" aria-hidden="true"></i>'
    }).appendTo('body');

    scrollTopButton.on('click', function () {
        $('html, body').animate({ scrollTop: 0 }, 550);
    });

    function revealElements() {
        $('.reveal-on-scroll').each(function () {
            if ($(this).offset().top < $(window).scrollTop() + $(window).height() - 60) {
                $(this).addClass('is-visible');
            }
        });
    }

    function animateCounters() {
        $('.counter:not(.counted)').each(function () {
            var counter = $(this);
            if (counter.offset().top < $(window).scrollTop() + $(window).height()) {
                counter.addClass('counted').animateNumber({ number: parseInt(counter.data('target'), 10) }, 1000);
            }
        });
    }

    // Keep the counter dependency-free while still animating the displayed values.
    $.fn.animateNumber = function (options, duration) {
        return this.each(function () {
            var element = $(this);
            var end = options.number;
            $({ value: 0 }).animate({ value: end }, {
                duration: duration,
                easing: 'swing',
                step: function () { element.text(Math.floor(this.value)); },
                complete: function () { element.text(end); }
            });
        });
    };

    revealElements();
    animateCounters();
    $(window).on('scroll', function () {
        revealElements();
        animateCounters();
        scrollTopButton.toggleClass('is-visible', $(window).scrollTop() > 350);
    });
});
