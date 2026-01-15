axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';
axios.defaults.headers.common['Content-Type'] = 'application/json';

// Add CSRF token to Axios requests if available
let token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found');
}

// Initialize form validation globally
$.validator.setDefaults({
    errorElement: 'div',
    errorClass: 'text-red-500', // Tailwind CSS class for error text color
    highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid').removeClass('is-valid');
    },
    unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid').addClass('is-valid');
    },
    errorPlacement: function (error, element) {
        // Find the parent element based on your HTML structure
        let parentElement = element.closest('div'); // Adjust the selector as needed

        // Check if the error container exists within the parent element
        let errorContainer = parentElement.find('.error-container');
        if (errorContainer.length) {
            // Append the error message to the error-container within the parent element
            error.appendTo(errorContainer);
        } else {
            // If error container not found, append the error message after the element
            error.insertAfter(element);
        }

        // Apply margin-top to the error element
        error.addClass('mt-1');
    }
});



// Custom message formatter for jQuery Validation
// Extend jQuery Validator messages with dynamic placeholders
$.extend($.validator.messages, {
    required: function (valid, element) {
        console.log(element.dataset)
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('{0} is required.', label);
    },
    remote: function (valid, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please fix this field.', label);
    },
    email: function (valid, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a valid email address for {0}.', label);
    },
    url: function (valid, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a valid URL for {0}.', label);
    },
    date: function (valid, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a valid date for {0}.', label);
    },
    dateISO: function (valid, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a valid date (ISO) for {0}.', label);
    },
    number: function (valid, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a valid number for {0}.', label);
    },
    digits: function (valid, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter only digits.', label);
    },
    equalTo: function (valid, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter the same value again for {0}.', label);
    },
    maxlength: function (valid, maxLength, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter no more than {0} characters for {1}.', maxLength, label);
    },
    minlength: function (valid, minLength, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter at least {0} characters for {1}.', minLength, label);
    },
    rangelength: function (valid, rangeLength, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a value between {0} and {1} characters long for {2}.', rangeLength[0], rangeLength[1], label);
    },
    range: function (valid, range, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a value between {0} and {1} for {2}.', range[0], range[1], label);
    },
    max: function (valid, max, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a value less than or equal to {0} for {1}.', max, label);
    },
    min: function (valid, min, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a value greater than or equal to {0} for {1}.', min, label);
    },
    step: function (valid, step, element) {
        var label = $('label[for="' + element.id + '"]').text() || element.getAttribute('aria-label') || element.name;
        return $.validator.format('Please enter a multiple of {0} for {1}.', step, label);
    }
});



// Custom function to show Toastify messages
const toast = {
    show(type, message) {
        let toastOptions = {
            text: message,
            duration: 5000, // 5 seconds duration for longer messages
            gravity: 'top',
            position: 'right',
            className: 'inline-block px-4 py-2 rounded-md shadow-md',
            close: false, // Show close button
            stopOnFocus: true, // Stop timer when notification is focused
        };

        switch (type) {
            case 'success':
                toastOptions.className += ' bg-green-200 text-green-800'; // Soft green color
                break;
            case 'error':
                toastOptions.className += ' bg-red-200 text-red-800'; // Soft red color
                break;
            case 'info':
                toastOptions.className += ' bg-blue-200 text-blue-800'; // Soft blue color
                break;
            case 'warning':
                toastOptions.className += ' bg-yellow-200 text-yellow-800'; // Soft yellow color
                break;
            default:
                toastOptions.className += ' bg-gray-200 text-gray-800'; // Soft gray color
                break;
        }

        Toastify(toastOptions).showToast();
    }
};

$(function () {
    $('.us-phone').each(function () {
        $(this).usPhoneFormat({
            format: $(this).data('format') || 'xxx-xxx-xxxx',
        });
    })
})

function isEmpty(value) {
    return value == null || value == '' || value == undefined;
}


function numberOnly() {
    $('.num-only').on('input', function () {
        var inputValue = $(this).val();
        var cleanedValue = inputValue.replace(/[^\d]/g, '');
        var min = $(this).attr('min');
        var max = $(this).attr('max');

        // Check if min and max attributes are set
        if (min !== undefined && max !== undefined) {
            cleanedValue = Math.min(max, Math.max(min, cleanedValue)); // Limit the value between min and max
        } else if (min !== undefined) {
            cleanedValue = Math.max(min, cleanedValue); // Limit the value to min if only min is set
        } else if (max !== undefined) {
            cleanedValue = Math.min(max, cleanedValue); // Limit the value to max if only max is set
        }

        $(this).val(cleanedValue);
    });
}

function amountOnly() {
    $('.amount-only').on('input', function () {
        var inputValue = $(this).val();
        var cleanedValue = inputValue.replace(/[^\d.-]/g, '');
        var min = $(this).attr('min');
        var max = $(this).attr('max');

        // Additional logic for decimal and negative numbers
        cleanedValue = cleanedValue.replace(/(\..*)\./g, '$1');
        cleanedValue = cleanedValue.replace(/(\-.*\-.*)\-/g, '$1');
        cleanedValue = cleanedValue.replace(/^-{2,}/, '-');
        cleanedValue = cleanedValue.replace(/^\./, '');

        // Check if min and max attributes are set
        if (min !== undefined && max !== undefined) {
            cleanedValue = Math.min(max, Math.max(min, cleanedValue)); // Limit the value between min and max
        } else if (min !== undefined) {
            cleanedValue = Math.max(min, cleanedValue); // Limit the value to min if only min is set
        } else if (max !== undefined) {
            cleanedValue = Math.min(max, cleanedValue); // Limit the value to max if only max is set
        }

        $(this).val(cleanedValue);
    });
}

function toFixedOnBlur() {
    $('.toFixed').on('blur', function () {
        var inputValue = $(this).val() || 0.00;
        var toFixedValue = $(this).data('tofixed') || 2;

        // Check if data-tofixed attribute is set and is a valid number
        if (!isNaN(parseFloat(inputValue)) && isFinite(inputValue)) {
            // Convert input value to a floating point number and apply toFixed
            var formattedValue = parseFloat(inputValue).toFixed(toFixedValue);
            $(this).val(formattedValue);
        }
    });
}

$(function(){
    numberOnly();
    amountOnly();
    toFixedOnBlur();
})


function confirmDelete(options) {
    const {
        title = 'Confirm Deletion',
        content = 'Are you sure you want to delete this record?',
        url,
        method,
        data = {},
        onSuccess,
        onFail,
        onCancel,
        ajaxOptions = {},
        confirmOptions = {},
    } = options;

    // Function to handle the deletion action
    function deleteRecord() {

        // Include forceDeleteChecked in data sent to the server
        const requestData = {
            ...data
        };

        $.ajax({
            url,
            method,
            data: requestData,
            ...ajaxOptions,
            success: onSuccess,
            error: onFail
        });
    }

    const dialogTitle = `${title}`;
    const dialogContent = `${content}`;

    // Delete confirm
    $.confirm({
        theme: 'material',
        scrollToPreviousElement: false,
        scrollToPreviousElementAnimate: false,
        title: dialogTitle,
        content: dialogContent,
        buttons: {
            confirm: {
                text: 'Delete',
                btnClass: 'btn btn-danger',
                action: deleteRecord
            },
            cancel: {
                text: 'Cancel',
                btnClass: 'btn btn-secondary',
                action: onCancel
            }
        },
        ...confirmOptions
    });
}
