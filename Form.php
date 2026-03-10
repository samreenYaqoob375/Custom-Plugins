<?php
/*
Plugin Name: Custom Form Plugin
Plugin URI: http://yourwebsite.com/
Description: A simple form with name, phone, email, room selection, and date input.
Version: 1.2
Author: Your Name
Author URI: http://yourwebsite.com/
*/

// Start the session to store the success message
session_start();

// Shortcode to display the form
function custom_form_shortcode() {
    ob_start(); // Start output buffering
    
    // Check if the form has been submitted and data is successfully inserted
    if (isset($_POST['submit_form'])) {
        global $wpdb;

        // Sanitize form inputs
        $first_name = sanitize_text_field($_POST['username']);
        $second_name = sanitize_text_field($_POST['secondname']);
        $last_name = sanitize_text_field($_POST['lastname']);
        $country_code = sanitize_text_field($_POST['country_code']);
        $phone_number = sanitize_text_field($_POST['phone_number']);
        $email = sanitize_email($_POST['email']);
        $rooms = sanitize_text_field($_POST['rooms']);
        $date = sanitize_text_field($_POST['date']);

        // Combine country code and phone number
        $full_phone = $country_code . $phone_number;

        // Insert data into the database (use the correct table name without prefix)
        $table_name = 'hotelbooking'; // No prefix, matching your table creation
        $insert_result = $wpdb->insert(
            $table_name,
            array(
                'First_name' => $first_name,
                'second_name' => $second_name,
                'Last_name' => $last_name,
                'p_hone' => $full_phone,
                'e_mail' => $email,
                'r_oom' => $rooms,
                'd_ate' => $date
            )
        );

        // Check if the insert was successful
        if ($insert_result === false) {
            // If there was an error, store error message in session
            $_SESSION['form_error'] = 'Error: ' . $wpdb->last_error;
        } else {
            // Store success message in session
            $_SESSION['form_success'] = 'Your booking has been submitted successfully!';
        }
    }
    
    // Check if a success message is stored in the session
    if (isset($_SESSION['form_success'])) {
        echo '<div class="form-success">' . $_SESSION['form_success'] . '</div>';
        unset($_SESSION['form_success']);
    }
    
    // Check if an error message is stored in the session
    if (isset($_SESSION['form_error'])) {
        echo '<div class="form-error">' . $_SESSION['form_error'] . '</div>';
        unset($_SESSION['form_error']);
    }
    
    ?>
    <form id="custom_form" method="POST" action="">
        <div class="form-field">
            <label for="username">First Name</label>
            <input type="text" id="username" name="username" required />
        </div>

        <div class="form-field">
            <label for="secondname">Second Name</label>
            <input type="text" id="secondname" name="secondname" required />
        </div>

        <div class="form-field">
            <label for="lastname">Last Name</label>
            <input type="text" id="lastname" name="lastname" required />
        </div>

        <!-- Phone Number with Country Code -->
        <div class="form-field">
            <label for="phone">Phone Number (with country code)</label>
            <div class="phone-wrapper">
                <select name="country_code" id="country_code" required>
                    <option value="+1">+1 (USA)</option>
                    <option value="+44">+44 (UK)</option>
                    <option value="+91">+91 (India)</option>
                    <option value="+61">+61 (Australia)</option>
                    <option value="+92">+92 (Pakistan)</option>
                    <!-- Add more countries as needed -->
                </select>
                <input type="text" id="phone_number" name="phone_number" placeholder="Phone Number" required />
            </div>
        </div>

        <div class="form-field">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required />
        </div>

        <div class="form-field">
            <label for="rooms">Room Selection</label>
            <select name="rooms" id="rooms">
                <option value="simple">Simple</option>
                <option value="better">Better</option>
                <option value="luxury">Luxury</option>
            </select>
        </div>

        <div class="form-field">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" required />
        </div>

        <input type="submit" value="Submit" name="submit_form" />
    </form>

    <?php
    return ob_get_clean(); // Return form content
}

// Register the shortcode
add_shortcode('custom_form', 'custom_form_shortcode');

// Add CSS directly into the PHP file
function custom_form_styles() {
    ?>
    <style>
        #custom_form {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            background-color: #f3f3f3;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .form-field {
            margin-bottom: 20px;
        }
        .form-field label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }
        .form-field input, .form-field select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
            background-color: #fff;
        }
        .form-field input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
            border: none;
            cursor: pointer;
            padding: 12px;
            border-radius: 5px;
        }
        .form-field input[type="submit"]:hover {
            background-color: #45a049;
        }
        .phone-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .phone-wrapper select {
            width: 30%;
            padding: 12px;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .phone-wrapper input {
            width: 65%;
            padding: 12px;
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-success {
            color: #4CAF50;
            margin-top: 10px;
            font-size: 16px;
        }
        .form-error {
            color: #e74c3c;
            margin-top: 10px;
            font-size: 16px;
        }
    </style>
    <?php
}
add_action('wp_head', 'custom_form_styles');
?>