
$(function () {
    $('#year').text(new Date().getFullYear());

    $('#registrationForm').on('submit', function (event) {
        const phone = $('input[name="phone"]').val().trim();
        const email = $('input[name="email"]').val().trim();

        let messages = [];

        if (!/^[0-9]{10}$/.test(phone)) {
            messages.push('Enter a valid 10-digit phone number.');
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            messages.push('Enter a valid email address.');
        }

        if (!$('#agree').is(':checked')) {
            messages.push('Please confirm that the information is correct.');
        }

        if (messages.length > 0) {
            event.preventDefault();
            alert(messages.join('\n'));
        }
    });

    $('input[name="phone"]').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });
});
