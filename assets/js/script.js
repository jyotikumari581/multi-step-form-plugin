jQuery(function ($) {

    let step = 1;

    function updateStep() {
        $('.ms-step').removeClass('active');
        $('.ms-step[data-step="' + step + '"]').addClass('active');
 
      $('.ms-progress span').removeClass('active');
        $('.ms-progress span').each(function (i) {
            if (i < step) {
                $(this).addClass('active');
            }
        });
          if (step === 4) {
          $('.ms-close').fadeIn();
    } else {
        $('.ms-close').hide();
    }
        
    }

  
    $(document).on('click', '.ms-form', function (e) {
        e.preventDefault();
        $('#msFormOverlay').fadeIn();

        step = 1;
        updateStep();

        // reset form
        $('input').val('');
        $('.ms-error').remove();
        $('input').removeClass('error');
    });

  
    $('#msFormOverlay').click(function (e) {
        if (e.target.id === 'msFormOverlay') {
            $(this).fadeOut();
        }
    });

   
    function validateStep() {

        let isValid = true;

        $('.ms-error').remove();
        $('input').removeClass('error');

        if (step === 1) {
                let email = $('#msEmail').val().trim();

            if (email === '') {
             showError('#msEmail', 'Email is required');
                isValid = false;
            }
            else if (!/^\S+@\S+\.\S+$/.test(email)) {
                 showError('#msEmail', 'Enter valid email');
                isValid = false;
            }
        }

        if (step === 2) {
            let name = $('#msName').val().trim();

            if (name === '') {
                 showError('#msName', 'Name is required');
                isValid = false;
            }
        }

        if (step === 3) {
            let phone = $('#msPhone').val().replace(/\D/g, '');

            if (phone.length < 10) {
                showError('#msPhone', 'Enter valid phone number');
                isValid = false;
            }
        }

        return isValid;
    }

    function showError(selector, message) {
        $(selector).addClass('error');
        $(selector).after('<div class="ms-error">' + message + '</div>');
    }

  
    $(document).on('click', '.ms-next', function () {

        if (!validateStep()) return;

        if (step < 4) {
            step++;
            updateStep();
        }
    });

 
    $(document).on('click', '.ms-back', function () {
        if (step > 1) {
            step--;
            updateStep();
        }
    });

  
 $(document).on('click', '.ms-submit', function () {

    if (!validateStep()) return;

    let $btn = $(this);
 
    $btn.addClass('loading').text('Submitting...');

     let data = {
        action: 'ms_submit_form',
        email: $('#msEmail').val(),
        name: $('#msName').val(),
        phone: $('#msPhone').val()
    };

    $.post(msFormAjax.ajaxurl, data, function (response) {

        if (response.success) {
            step = 4;
            updateStep();
        } else {
            alert('Something went wrong. Please try again.');
 
            $btn.removeClass('loading').text('Submit');
        }

    }).fail(function () {

        alert('Network error. Please try again.');
 
        $btn.removeClass('loading').text('Submit');
    });

});

  
    $(document).on('input', 'input', function () {
        $(this).removeClass('error');
         $(this).next('.ms-error').remove();
    });

    
    $(document).on('input', '#msPhone', function () {

        let val = this.value.replace(/\D/g, '').substring(0, 10);

        let area = val.substring(0, 3);
        let middle = val.substring(3, 6);
        let last = val.substring(6, 10);

        if (val.length > 6) {
            this.value = '(' + area + ') ' + middle + '-' + last;
        }
        else if (val.length > 3) {
            this.value = '(' + area + ') ' + middle;
        }
        else if (val.length > 0) {
            this.value = '(' + area;
        }
    });
    
    $(document).on('click', '.ms-close', function () {
    $('#msFormOverlay').fadeOut();
});


$(document).on('keydown', '#msPhone', function (e) {
 
    if (
        e.key === "Backspace" ||
        e.key === "Delete" ||
        e.key === "ArrowLeft" ||
        e.key === "ArrowRight" ||
        e.key === "Tab"
    ) {
        return;
    }
 
    if (!/^\d$/.test(e.key)) {
        e.preventDefault();
    }
});

});