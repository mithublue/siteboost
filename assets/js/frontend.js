/**
 * SiteBoost Frontend JavaScript
 */

(function ($) {
    'use strict';

    /**
     * Contact Form Handler
     */
    const ContactForm = {
        init: function () {
            $(document).on('submit', '.siteboost-contact-form', this.handleSubmit);
        },

        handleSubmit: function (e) {
            e.preventDefault();

            const $form = $(this);
            const $submit = $form.find('.siteboost-form-submit');
            const $message = $form.find('.siteboost-form-message');
            const originalText = $submit.text();

            // Show loading state.
            $submit.prop('disabled', true).text('Sending...');
            $message.hide();

            $.ajax({
                url: siteboostPublic.ajaxUrl,
                type: 'POST',
                data: $form.serialize(),
                success: function (response) {
                    $submit.prop('disabled', false).text(originalText);

                    if (response.success) {
                        $message
                            .removeClass('error')
                            .addClass('success')
                            .html(response.data.message)
                            .fadeIn();
                        $form[0].reset();
                    } else {
                        $message
                            .removeClass('success')
                            .addClass('error')
                            .html(response.data.message)
                            .fadeIn();
                    }
                },
                error: function () {
                    $submit.prop('disabled', false).text(originalText);
                    $message
                        .removeClass('success')
                        .addClass('error')
                        .html('An error occurred. Please try again.')
                        .fadeIn();
                }
            });
        }
    };

    /**
     * Cookie Consent Handler
     */
    const CookieConsent = {
        init: function () {
            $(document).on('click', '.siteboost-cookie-accept', this.accept);
            $(document).on('click', '.siteboost-cookie-decline', this.decline);
        },

        accept: function () {
            CookieConsent.setCookie('siteboost_cookie_consent', 'accepted', 365);
            $('.siteboost-cookie-banner').fadeOut(300, function () {
                $(this).remove();
            });
        },

        decline: function () {
            CookieConsent.setCookie('siteboost_cookie_consent', 'declined', 365);
            $('.siteboost-cookie-banner').fadeOut(300, function () {
                $(this).remove();
            });
        },

        setCookie: function (name, value, days) {
            const date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            const expires = 'expires=' + date.toUTCString();
            document.cookie = name + '=' + value + ';' + expires + ';path=/';
        }
    };

    /**
     * Initialize on document ready
     */
    $(document).ready(function () {
        ContactForm.init();
        CookieConsent.init();
    });

})(jQuery);
