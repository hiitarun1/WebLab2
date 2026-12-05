/**
 * Client-side validation, live UX feedback, and double-submit guard
 * using jQuery for the Online Application & Registration Form.
 */
(function ($) {
    'use strict';

    var FIELD_ORDER = [
        'full_name',
        'email',
        'mobile',
        'dob',
        'gender',
        'college_name',
        'qualification',
        'course',
        'year_of_study',
        'address',
        'city',
        'state',
        'pin_code',
        'terms'
    ];

    var FIELD_LABELS = {
        full_name: 'Full Name',
        email: 'Email Address',
        mobile: 'Mobile Number',
        dob: 'Date of Birth',
        gender: 'Gender',
        college_name: 'College / Institution Name',
        qualification: 'Current Qualification',
        course: 'Course / Programme Applying For',
        year_of_study: 'Year of Study',
        address: 'Permanent Address',
        city: 'City',
        state: 'State',
        pin_code: 'PIN Code',
        terms: 'Terms and Conditions'
    };

    var NAME_REGEX = /^[\p{L}\s.'-]+$/u;
    var EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    /**
     * Parses a YYYY-MM-DD string safely as a local calendar date.
     */
    function parseIsoDate(value) {
        var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value);
        if (!match) {
            return null;
        }
        var year = parseInt(match[1], 10);
        var month = parseInt(match[2], 10) - 1;
        var day = parseInt(match[3], 10);
        var date = new Date(year, month, day);
        if (
            date.getFullYear() !== year ||
            date.getMonth() !== month ||
            date.getDate() !== day
        ) {
            return null;
        }
        return date;
    }

    /**
     * Computes exact completed age in years as of today.
     */
    function calculateAge(birthDate, today) {
        var age = today.getFullYear() - birthDate.getFullYear();
        var monthDiff = today.getMonth() - birthDate.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
            age -= 1;
        }
        return age;
    }

    /**
     * Validates a single field by name and returns an error string (or '' if valid).
     */
    function getFieldError(fieldName) {
        var rawVal;

        switch (fieldName) {
            case 'full_name':
                rawVal = $.trim($('#full_name').val()).replace(/\s+/g, ' ');
                if (!rawVal) return 'Full name is required.';
                if (rawVal.length < 2 || rawVal.length > 100) return 'Full name must be between 2 and 100 characters.';
                if (!NAME_REGEX.test(rawVal)) return 'Full name may contain only letters, spaces, periods, apostrophes, and hyphens.';
                return '';

            case 'email':
                rawVal = $.trim($('#email').val());
                if (!rawVal) return 'Email address is required.';
                if (rawVal.length > 150 || !EMAIL_REGEX.test(rawVal)) return 'Enter a valid email address (for example, name@domain.com).';
                return '';

            case 'mobile':
                rawVal = $.trim($('#mobile').val()).replace(/[\s-]+/g, '');
                if (!rawVal) return 'Mobile number is required.';
                if (!/^\d{10}$/.test(rawVal) || rawVal === '0000000000') return 'Enter a valid 10-digit mobile number.';
                return '';

            case 'dob':
                rawVal = $.trim($('#dob').val());
                if (!rawVal) return 'Date of birth is required.';
                var dob = parseIsoDate(rawVal);
                if (!dob) return 'Enter a valid calendar date of birth.';
                var today = new Date();
                today.setHours(0, 0, 0, 0);
                if (dob >= today) return 'Date of birth cannot be today or in the future.';
                var age = calculateAge(dob, today);
                if (age < 15 || age > 80) return 'Applicant age must be between 15 and 80 years.';
                return '';

            case 'gender':
                if ($('input[name="gender"]:checked').length === 0) return 'Please select a gender option.';
                return '';

            case 'college_name':
                rawVal = $.trim($('#college_name').val()).replace(/\s+/g, ' ');
                if (!rawVal) return 'College or institution name is required.';
                if (rawVal.length < 2 || rawVal.length > 150) return 'College name must be between 2 and 150 characters.';
                if (/[<>]/.test(rawVal)) return 'College name contains invalid characters.';
                return '';

            case 'qualification':
                if (!$.trim($('#qualification').val())) return 'Please select your current qualification.';
                return '';

            case 'course':
                if (!$.trim($('#course').val())) return 'Please select the course or programme you are applying for.';
                return '';

            case 'year_of_study':
                if (!$.trim($('#year_of_study').val())) return 'Please select your current year of study.';
                return '';

            case 'address':
                rawVal = $.trim($('#address').val());
                if (!rawVal) return 'Permanent address is required.';
                if (rawVal.length < 10 || rawVal.length > 300) return 'Permanent address must be between 10 and 300 characters.';
                return '';

            case 'city':
                rawVal = $.trim($('#city').val()).replace(/\s+/g, ' ');
                if (!rawVal) return 'City is required.';
                if (rawVal.length < 2 || rawVal.length > 80 || !NAME_REGEX.test(rawVal)) return 'Enter a valid city name (2 to 80 letters).';
                return '';

            case 'state':
                rawVal = $.trim($('#state').val()).replace(/\s+/g, ' ');
                if (!rawVal) return 'State is required.';
                if (rawVal.length < 2 || rawVal.length > 80 || !NAME_REGEX.test(rawVal)) return 'Enter a valid state name (2 to 80 letters).';
                return '';

            case 'pin_code':
                rawVal = $.trim($('#pin_code').val());
                if (!rawVal) return 'PIN code is required.';
                if (!/^\d{6}$/.test(rawVal)) return 'Enter a valid 6-digit numeric PIN code.';
                return '';

            case 'terms':
                if (!$('#terms').is(':checked')) return 'You must accept the Terms and Conditions before submitting.';
                return '';

            default:
                return '';
        }
    }

    /**
     * Applies or clears the inline error state for a given field.
     */
    function renderFieldError(fieldName, errorMessage) {
        var $errorEl = $('#error-' + fieldName);

        if (fieldName === 'gender') {
            var $fieldset = $('.radio-fieldset');
            $fieldset.toggleClass('is-invalid', Boolean(errorMessage));
        } else if (fieldName === 'terms') {
            $('.checkbox-wrap').toggleClass('is-invalid', Boolean(errorMessage));
            $('#terms').attr('aria-invalid', errorMessage ? 'true' : 'false');
        } else {
            var $input = $('#' + fieldName);
            $input.toggleClass('is-invalid', Boolean(errorMessage));
            $input.attr('aria-invalid', errorMessage ? 'true' : 'false');
        }

        if (errorMessage) {
            $errorEl.html(
                '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex-shrink:0;margin-top:2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>' +
                '<span></span>'
            );
            $errorEl.find('span').text(errorMessage);
        } else {
            $errorEl.empty();
        }
    }

    /**
     * Updates the live completion counter and progress bar.
     */
    function updateProgress() {
        var completed = 0;
        for (var i = 0; i < FIELD_ORDER.length; i += 1) {
            if (getFieldError(FIELD_ORDER[i]) === '') {
                completed += 1;
            }
        }
        var total = FIELD_ORDER.length;
        var percent = Math.round((completed / total) * 100);

        $('#progress-count').text(completed + ' of ' + total + ' required');
        $('#progress-fill').css('width', percent + '%');
        $('.progress-track').attr('aria-valuenow', completed);
    }

    /**
     * Updates the address character counter.
     */
    function updateAddressCounter() {
        var len = $('#address').val().length;
        $('#address-count').text(len + ' / 300 characters');
    }

    /**
     * Focus target ID for each field when jumping from the error summary.
     */
    function getFocusTargetId(fieldName) {
        return fieldName === 'gender' ? 'gender_0' : fieldName;
    }

    $(function () {
        var $form = $('#registration-form');
        if ($form.length === 0) {
            return;
        }

        var isSubmitting = false;
        var touched = {};

        // Strip non-digits cleanly while typing PIN code
        $('#pin_code').on('input', function () {
            var cleaned = $(this).val().replace(/\D/g, '').slice(0, 6);
            if ($(this).val() !== cleaned) {
                $(this).val(cleaned);
            }
        });

        // Strip invalid non-phone characters while typing mobile
        $('#mobile').on('input', function () {
            var cleaned = $(this).val().replace(/[^\d\s-]/g, '');
            if ($(this).val() !== cleaned) {
                $(this).val(cleaned);
            }
        });

        // Live character counter on address
        $('#address').on('input', updateAddressCounter);

        // Validate on blur/change and clear errors immediately once corrected
        $.each(FIELD_ORDER, function (_, fieldName) {
            if (fieldName === 'gender') {
                $('input[name="gender"]').on('change', function () {
                    touched.gender = true;
                    renderFieldError('gender', getFieldError('gender'));
                    updateProgress();
                });
                return;
            }

            if (fieldName === 'terms') {
                $('#terms').on('change', function () {
                    touched.terms = true;
                    renderFieldError('terms', getFieldError('terms'));
                    updateProgress();
                });
                return;
            }

            var $field = $('#' + fieldName);
            $field.on('blur change', function () {
                touched[fieldName] = true;
                renderFieldError(fieldName, getFieldError(fieldName));
                updateProgress();
            });

            $field.on('input', function () {
                updateProgress();
                if (touched[fieldName] || $field.hasClass('is-invalid')) {
                    renderFieldError(fieldName, getFieldError(fieldName));
                }
            });
        });

        // Submit handler with full validation & double-submit protection
        $form.on('submit', function (event) {
            if (isSubmitting) {
                event.preventDefault();
                return;
            }

            var errors = [];
            var firstInvalidField = null;

            $.each(FIELD_ORDER, function (_, fieldName) {
                touched[fieldName] = true;
                var msg = getFieldError(fieldName);
                renderFieldError(fieldName, msg);
                if (msg) {
                    errors.push({ field: fieldName, message: msg });
                    if (!firstInvalidField) {
                        firstInvalidField = fieldName;
                    }
                }
            });

            updateProgress();

            var $summary = $('#form-error-summary');
            var $summaryList = $('#error-summary-list');

            if (errors.length > 0) {
                event.preventDefault();
                $summaryList.empty();

                $.each(errors, function (_, err) {
                    var $li = $('<li></li>');
                    var $link = $('<a></a>')
                        .attr('href', '#' + getFocusTargetId(err.field))
                        .text(FIELD_LABELS[err.field] + ': ' + err.message)
                        .on('click', function (e) {
                            e.preventDefault();
                            $('#' + getFocusTargetId(err.field)).focus();
                        });
                    $li.append($link);
                    $summaryList.append($li);
                });

                $('#error-summary-title').text(
                    'Please fix ' + errors.length + (errors.length === 1 ? ' field' : ' fields') + ' before submitting'
                );
                $summary.prop('hidden', false);
                $summary.focus();
                return;
            }

            // Validation passed: prevent duplicate submissions
            $summary.prop('hidden', true);
            isSubmitting = true;
            $('#submit-btn')
                .prop('disabled', true)
                .attr('aria-disabled', 'true')
                .text('Submitting Application...');
        });

        // Reset handler clears values, visual errors, progress, and submit lock
        $form.on('reset', function () {
            window.setTimeout(function () {
                isSubmitting = false;
                touched = {};
                $.each(FIELD_ORDER, function (_, fieldName) {
                    renderFieldError(fieldName, '');
                });
                $('#form-error-summary').prop('hidden', true);
                $('#error-summary-list').empty();
                $('#submit-btn')
                    .prop('disabled', false)
                    .removeAttr('aria-disabled')
                    .text('Submit Application');
                updateAddressCounter();
                updateProgress();
            }, 0);
        });

        // Restore interactive submit state if page is restored from browser bfcache
        $(window).on('pageshow', function () {
            isSubmitting = false;
            $('#submit-btn')
                .prop('disabled', false)
                .removeAttr('aria-disabled')
                .text('Submit Application');
            updateAddressCounter();
            updateProgress();
        });

        updateAddressCounter();
        updateProgress();
    });
}(jQuery));
