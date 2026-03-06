$(document).ready(function() {
    const authWrapper = $('.auth-wrapper');
    const loginTrigger = $('.login-trigger');
    const forgotTrigger = $('.forgot-trigger');

    // Toggle to Forgot Password
    if(forgotTrigger.length) {
        forgotTrigger.on('click', function(e) {
            e.preventDefault();
            authWrapper.addClass('toggled');
        });
    }

    // Toggle back to Login
    if(loginTrigger.length) {
        loginTrigger.on('click', function(e) {
            e.preventDefault();
            authWrapper.removeClass('toggled');
        });
    }

    // Login Form Validation
    // Login Form Submission
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        let isValid = true;
        const form = $(this);
        const submitBtn = form.find('.submit-button');
        
        // Clear previous errors
        $('.field-wrapper input').removeClass('error');
        $('.error-message').removeClass('show');

        // Validation Logic
        const username = $('input[name="username"]');
        if(username.val().trim() === '') {
            username.addClass('error');
            username.siblings('.error-message').addClass('show').text('Username is required');
            isValid = false;
        }

        const password = $('input[name="password"]');
        if(password.val().trim() === '') {
            password.addClass('error');
            password.siblings('.error-message').addClass('show').text('Password is required');
            isValid = false;
        }

        if(!isValid) return false;

        // AJAX Submission
        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: form.serialize(),
            beforeSend: function() {
                submitBtn.prop('disabled', true).text('Logging in...');
            },
            success: function(response) {
                if(response.success) {
                    toastr.success(response.message);
                    setTimeout(function() {
                        window.location.href = response.redirect_url;
                    }, 1000);
                }
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).text('Login');
                
                if(xhr.responseJSON) {
                    const res = xhr.responseJSON;
                    
                    if(res.errors) {
                        // Validation Errors
                        $.each(res.errors, function(key, value) {
                            const input = $('input[name="'+key+'"]');
                            input.addClass('error');
                            input.siblings('.error-message').addClass('show').text(value[0]);
                        });
                        toastr.error('Please check the form for errors.');
                    } else if(res.message) {
                        // Auth Failed Error
                        toastr.error(res.message);
                    } else {
                        toastr.error('An unknown error occurred.');
                    }
                } else {
                    toastr.error('Server Error: ' + xhr.statusText);
                }
            }
        });
    });

    // Forgot Password Form Validation
    $('#forgotForm').on('submit', function(e) {
        let isValid = true;

        // Clear previous errors
        $('.field-wrapper input').removeClass('error');
        $('.error-message').removeClass('show');

        // Validate Email
        const email = $('input[name="email"]');
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if(email.val().trim() === '') {
            email.addClass('error');
            email.siblings('.error-message').addClass('show').text('Email is required');
            isValid = false;
        } else if(!emailPattern.test(email.val().trim())) {
            email.addClass('error');
            email.siblings('.error-message').addClass('show').text('Please enter a valid email');
            isValid = false;
        }

        if(!isValid) {
            e.preventDefault();
            return false;
        }
    });

    // Toggle Password Visibility
    $('#togglePassword').on('click', function() {
        const passwordInput = $('input[name="password"]');
        const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
        passwordInput.attr('type', type);
        
        // Toggle Icon
        $(this).toggleClass('fa-eye fa-eye-slash');
    });

    // Remove error on input
    $('.field-wrapper input').on('input', function() {
        $(this).removeClass('error');
        $(this).siblings('.error-message').removeClass('show');
    });

    // Real-time Validation on Blur
    $('.field-wrapper input').on('blur', function() {
        const input = $(this);
        const name = input.attr('name');
        
        if(name === 'username') {
            if(input.val().trim() === '') {
                input.addClass('error');
                input.siblings('.error-message').addClass('show').text('Username is required');
            }
        }
        
        if(name === 'password') {
            if(input.val().trim() === '') {
                input.addClass('error');
                input.siblings('.error-message').addClass('show').text('Password is required');
            }
        }

        if(name === 'email') {
             const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
             if(input.val().trim() === '') {
                input.addClass('error');
                input.siblings('.error-message').addClass('show').text('Email is required');
             } else if(!emailPattern.test(input.val().trim())) {
                input.addClass('error');
                input.siblings('.error-message').addClass('show').text('Please enter a valid email');
             }
        }
    });
});
