$(document).ready(function() {
    // Height adjustments
    $('.winHeight').css('height', $(window).height());

    // Password Toggle Functionality
    const togglePassword = document.querySelector("#togglePassword");
    const passwordInput = document.querySelector("#dzPassword");
    const eyeIcon = document.querySelector("#eyeIcon");

    if(togglePassword) {
        togglePassword.addEventListener("click", function () {
            const type = passwordInput.getAttribute("type") === "password" ? "text" : "password";
            passwordInput.setAttribute("type", type);
            eyeIcon.textContent = type === "password" ? "visibility" : "visibility_off";
        });
    }

    const toggleConfirmPassword = document.querySelector("#toggleConfirmPassword");
    const confirmPasswordInput = document.querySelector("#dzConfirmPassword");
    const eyeIconConfirm = document.querySelector("#eyeIconConfirm");

    if(toggleConfirmPassword) {
        toggleConfirmPassword.addEventListener("click", function () {
            const type = confirmPasswordInput.getAttribute("type") === "password" ? "text" : "password";
            confirmPasswordInput.setAttribute("type", type);
            eyeIconConfirm.textContent = type === "password" ? "visibility" : "visibility_off";
        });
    }

    const toggleSignPassword = document.querySelector("#toggleSignPassword");
    const signPasswordInput = document.querySelector("#signPassword");
    const eyeIconSign = document.querySelector("#eyeIconSign");

    if(toggleSignPassword) {
        toggleSignPassword.addEventListener("click", function () {
            const type = signPasswordInput.getAttribute("type") === "password" ? "text" : "password";
            signPasswordInput.setAttribute("type", type);
            eyeIconSign.textContent = type === "password" ? "visibility" : "visibility_off";
        });
    }

    // Login Form Validation
    $("#login-form").validate({
        rules: {
            email: {
                required: true,
                email: true
            },
            password: {
                required: true
            }
        },
        messages: {
            email: {
                required: "Please enter your email",
                email: "Please enter a valid email address"
            },
            password: {
                required: "Please enter your password"
            }
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback text-danger d-block');
            element.closest('.form-group').append(error);
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function(form) {
            var $btn = $('#btn-login');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Logging in...');
            $('#login-error-msg').hide();
            $(".invalid-feedback.server-error").remove(); // Remove previous server errors
            
            $.ajax({
                url: window.routes.loginSubmit,
                type: 'POST',
                data: $(form).serialize(),
                success: function(response) {
                    if (response.status === 'success') {
                        Toastify({
                            text: response.message || "Login successful!",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                            stopOnFocus: true,
                        }).showToast();
                        
                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).text('Login');
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            let input = $('[name="'+key+'"]');
                            input.addClass('is-invalid');
                            input.closest('.form-group').append('<span class="invalid-feedback text-danger d-block server-error">'+value[0]+'</span>');
                        });
                    } else {
                        $('#login-error-msg').text('An error occurred. Please try again later.').show();
                    }
                }
            });
        }
    });

    // Registration Form Validation
    $("#signup-form").validate({
        rules: {
            name: "required",
            username: "required",
            email: {
                required: true,
                email: true
            },
            password: {
                required: true,
                minlength: 6
            },
            password_confirmation: {
                required: true,
                equalTo: "#signPassword"
            },
            terms: "required"
        },
        messages: {
            name: "Please enter your full name",
            username: "Please enter your username",
            email: "Please enter a valid email address",
            password: {
                required: "Please provide a password",
                minlength: "Your password must be at least 6 characters long"
            },
            password_confirmation: {
                required: "Please re-type your password",
                equalTo: "Please enter the same password as above"
            },
            terms: "You must agree to the terms"
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback text-danger d-block');
            if(element.attr("name") == "terms") {
                error.insertAfter(element.closest('.m-b30'));
            } else {
                element.closest('.form-group').append(error);
            }
        },
        highlight: function (element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        },
        submitHandler: function(form) {
            var $btn = $('#btn-signup');
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');
            $('#signup-error-msg').hide();
            $(".invalid-feedback.server-error").remove(); // Remove previous server errors
            
            $.ajax({
                url: window.routes.registerSubmit,
                type: 'POST',
                data: $(form).serialize(),
                success: function(response) {
                    if (response.status === 'success') {
                        Toastify({
                            text: response.message || "Account created successfully!",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                            stopOnFocus: true,
                        }).showToast();

                        setTimeout(function() {
                            window.location.href = response.redirect;
                        }, 1000);
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).text('Submit');
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            let input = $('[name="'+key+'"]');
                            input.addClass('is-invalid');
                            input.closest('.form-group').append('<span class="invalid-feedback text-danger d-block server-error">'+value[0]+'</span>');
                        });
                    } else {
                        $('#signup-error-msg').text('An error occurred. Please try again later.').show();
                    }
                }
            });
        }
    });
});
