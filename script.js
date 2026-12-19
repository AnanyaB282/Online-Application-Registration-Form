
$(function () {

    $('#year').text(new Date().getFullYear());

    $('#registrationForm').on('submit', function (event) {

        event.preventDefault();

        const data = {
            name: $('input[name="name"]').val().trim(),
            email: $('input[name="email"]').val().trim(),
            phone: $('input[name="phone"]').val().trim(),
            dob: $('input[name="dob"]').val(),
            gender: $('select[name="gender"]').val(),
            course: $('select[name="course"]').val(),
            address: $('textarea[name="address"]').val().trim()
        };

        let messages = [];

        if (!data.name) {
            messages.push('Name is required.');
        }

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) {
            messages.push('Enter a valid email address.');
        }

        if (!/^[0-9]{10}$/.test(data.phone)) {
            messages.push('Enter a valid 10-digit phone number.');
        }

        if (!data.gender) {
            messages.push('Please select your gender.');
        }

        if (!data.course) {
            messages.push('Please select a course.');
        }

        if (!data.address) {
            messages.push('Address is required.');
        }

        if (!$('#agree').is(':checked')) {
            messages.push('Please confirm that the information is correct.');
        }

        if (messages.length > 0) {

            $('#errorList').empty();

            messages.forEach(function (message) {
                $('<li>').text(message).appendTo('#errorList');
            });

            $('#errors').prop('hidden', false);

            return;
        }

        $('#errors').prop('hidden', true);

        $('#thankYou').text(
            'Thank you, ' + data.name +
            '. Your submitted information is displayed below.'
        );

        const labels = {
            name: 'Full Name',
            email: 'Email Address',
            phone: 'Phone Number',
            gender: 'Gender',
            dob: 'Date of Birth',
            course: 'Course',
            address: 'Address'
        };

        $('#details').empty();

        Object.keys(labels).forEach(function (key) {

            const value = data[key] || 'Not provided';

            const row = $('<div>');

            $('<span>').text(labels[key]).appendTo(row);

            $('<strong>').text(value).appendTo(row);

            $('#details').append(row);

        });

        $('#formCard').prop('hidden', true);

        $('#successCard').prop('hidden', false);

        window.scrollTo(0, 0);

    });

    $('input[name="phone"]').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
    });

});
