<?php
/*
Plugin Name:  Multi Step Popup Form
Description: Custom multi-step popup form 
Version: 1.0
Author: Jyoti
*/

if (!defined('ABSPATH')) exit;

class MSMultiStepForm {

    public function __construct() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_footer', [$this, 'render_popup']);
    }

   public function enqueue_assets() {
    wp_enqueue_style('ms-form-style', plugin_dir_url(__FILE__) . 'assets/css/style.css');

    wp_enqueue_script(
        'ms-form-script',
        plugin_dir_url(__FILE__) . 'assets/js/script.js',
        ['jquery'],
        null,
        true
    );

    
    wp_localize_script('ms-form-script', 'msFormAjax', [
        'ajaxurl' => admin_url('admin-ajax.php')
    ]);
}

    public function render_popup() {
        ?>
        <div id="msFormOverlay">
            <div class="ms-form-box">
   <button class="ms-close">&times;</button>
                <div class="ms-step active" data-step="1">
                    <h2>Don’t wait any longer!</h2>
                    <p>Fill out this form and we’ll create the landscape of your dreams.</p>

                    <label>Email*</label>
                    <input type="email" id="msEmail" placeholder="email@email.com">
                   <p class="email-info">By entering your email information, you accept to receive emails from Wonder-land.</p>
                    <button class="ms-next">Next</button>
                </div>

                <div class="ms-step" data-step="2">
                    <h2>Don’t wait any longer!</h2>
                    <p>Fill out this form and we’ll create the landscape of your dreams.</p>

                    <label>First and last name</label>
                    <input type="text" id="msName" placeholder="Jane Doe">

                    <div class="ms-actions">
                        <button class="ms-back">Go back</button>
                        <button class="ms-next">Next</button>
                    </div>
                </div>

                <div class="ms-step" data-step="3">
                    <h2>Don’t wait any longer!</h2>
                    <p>Fill out this form and we’ll create the landscape of your dreams.</p>

                    <label>Phone number*</label>
                    <input type="text" id="msPhone" placeholder="(000) 000 - 0000">

                    <div class="ms-actions">
                        <button class="ms-back">Go back</button>
                        <button class="ms-submit">Submit</button>
                    </div>
                </div>

                <div class="ms-step" data-step="4">
                    <h2>Don’t wait any longer!</h2>

                    <div class="ms-success">
                        <span class="check"><svg width="17" height="17" viewBox="0 0 22 17" fill="none" xmlns="http://www.w3.org/2000/svg">
<path d="M6.80362 12.8783L1.7009 7.77556L0 9.47646L6.80362 16.2801L21.3828 1.7009L19.6819 0L6.80362 12.8783Z" fill="white"/>
</svg>
</span>
                        <div class="thankyou-msg"> <h3>Thank you!</h3>
                         <p>We’ve received your information and we’ll get back to you.</p>
                        </div>
                        
                    </div>
                   
                </div>

                <div class="ms-progress">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span></span>
                </div>

            </div>
        </div>
        <?php
    }
}

new MSMultiStepForm();



add_action('wp_ajax_ms_submit_form', 'ms_submit_form');
add_action('wp_ajax_nopriv_ms_submit_form', 'ms_submit_form');

function ms_submit_form() {

    $email = sanitize_email($_POST['email']);
    $name  = sanitize_text_field($_POST['name']);
    $phone = sanitize_text_field($_POST['phone']);

    if (empty($email) || empty($phone)) {
        wp_send_json_error(['message' => 'Required fields missing']);
    }

    $to = get_option('admin_email'); 
    $subject = "New Form Submission";

    $message = "
    New enquiry received:

    Name: $name
    Email: $email
    Phone: $phone
    ";

    $headers = ['Content-Type: text/plain; charset=UTF-8'];

    wp_mail($to, $subject, $message, $headers);

    wp_send_json_success(['message' => 'Email sent']);
}


 

