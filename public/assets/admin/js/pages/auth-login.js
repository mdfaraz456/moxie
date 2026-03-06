$(document).ready(function() {
    // #region agent log
    fetch('http://127.0.0.1:7243/ingest/50cdeaf4-7520-495d-8f46-ea0d21af68a0',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({location:'auth-login.js:ready',message:'auth-login.js document ready',data:{hasForm:!!$('#admin-login-form').length,jq:$().jquery},timestamp:Date.now(),sessionId:'debug-session',hypothesisId:'H3'})}).catch(function(){});
    // #endregion

    // CSRF Setup
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // --- Validation Function (Real-time) ---
    function validateField(input) {
        let val = input.val().trim();
        let wrapper = input.closest('.input-group');
        let errorMsg = input.closest('.mb-4').find('.validation-message');
        let label = input.closest('.mb-4').find('label').text();

        if (val === '') {
            wrapper.addClass('is-invalid');
            // Remove "Password" word from message if redundant
            errorMsg.text(label + ' is required.').slideDown(200);
            return false;
        } else {
            wrapper.removeClass('is-invalid');
            errorMsg.slideUp(200);
            return true;
        }
    }

    // Trigger on Keyup & Blur
    $('#username, #password').on('keyup blur', function() {
        validateField($(this));
    });

    // --- Login Submit Logic ---
    $('#admin-login-form').on('submit', function(e) {
        e.preventDefault();
        let form = $(this);
        // #region agent log
        fetch('http://127.0.0.1:7243/ingest/50cdeaf4-7520-495d-8f46-ea0d21af68a0',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({location:'auth-login.js:submitStart',message:'Form submit started',data:{action:form.data('action'),hasForm:!!form.length},timestamp:Date.now(),sessionId:'debug-session',hypothesisId:'H4'})}).catch(function(){});
        // #endregion
        let btn = $('#loginBtn');
        let originalText = btn.html();
        let isValid = true;

        // Check all fields
        form.find('input').each(function() {
            if (!validateField($(this))) {
                isValid = false;
            }
        });

        if (!isValid) return;

        // Loading State
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Signing In...');
        

        $.ajax({
            url: form.data('action'),
            type: "POST",
            data: form.serialize(),
            dataType: 'json',
            success: function(response) {
                // #region agent log
                fetch('http://127.0.0.1:7243/ingest/50cdeaf4-7520-495d-8f46-ea0d21af68a0',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({location:'auth-login.js:ajaxSuccess',message:'Login AJAX success',data:{success:!!response.success,hasRedirect:!!response.redirect_url},timestamp:Date.now(),sessionId:'debug-session',hypothesisId:'H4'})}).catch(function(){});
                // #endregion
                if (response.success) {
                    toastr.success("Login Successful. Redirecting...", "Success");
                    setTimeout(function() {
                        window.location.href = response.redirect_url;
                    }, 800);
                }
            },
            error: function(xhr) {
                // #region agent log
                fetch('http://127.0.0.1:7243/ingest/50cdeaf4-7520-495d-8f46-ea0d21af68a0',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({location:'auth-login.js:ajaxError',message:'Login AJAX error',data:{status:xhr.status,statusText:xhr.statusText},timestamp:Date.now(),sessionId:'debug-session',hypothesisId:'H4'})}).catch(function(){});
                // #endregion
                btn.prop('disabled', false).html(originalText);

                if (xhr.status === 401) {
                    toastr.error("Invalid Username or Password.", "Access Denied");
                } 
                else if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, val) {
                        let input = $('[name="'+key+'"]');
                        input.closest('.input-group').addClass('is-invalid');
                        input.closest('.mb-4').find('.validation-message').text(val[0]).slideDown();
                    });
                } 
                else {
                    toastr.error("System Error. Please try again later.", "Error");
                }
            }
        });
    });

    // --- Password Toggle ---
    $('#togglePassword').on('click', function() {
        let input = $('#password');
        let icon = $(this).find('i');
        if (input.attr('type') === "password") {
            input.attr('type', 'text');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        }
    });
});