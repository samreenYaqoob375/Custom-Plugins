<?php
/**
 * Plugin Name: Edit Record
 * Description: A plugin to edit hotel booking records via shortcode [edit_record id="X"].
 * Version: 1.0
 * Author: Your Name
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Register the shortcode
add_shortcode('edit_record', 'edit_record_shortcode');

// Shortcode function to display the edit form
function edit_record_shortcode($atts) {
    // Check if user is an admin
    if (!current_user_can('administrator')) {
        return '<p>You do not have permission to view this page.</p>';
    }

    // Get ID from shortcode attributes or URL
    $atts = shortcode_atts(array('id' => 0), $atts);
    $id = intval($atts['id']) ?: (isset($_GET['id']) ? intval($_GET['id']) : 0);

    if (!$id) {
        return '<p>No record selected. Please go to the View Records page and click "Edit" for a record to modify it here.</p>';
    }

    return edit_record_form($id);
}

// Function to display the edit form
function edit_record_form($id) {
    global $wpdb;
    $table_name = 'hotelbooking'; // No prefix, as per your View Record code

    // Fetch the record
    $record = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id));
    if (!$record) {
        return '<p>Record not found.</p>';
    }

    // Handle form submission
    if (isset($_POST['submit']) && wp_verify_nonce($_POST['_wpnonce'], 'edit_record')) {
        $first_name = sanitize_text_field($_POST['First_name']);
        $second_name = sanitize_text_field($_POST['second_name']);
        $last_name = sanitize_text_field($_POST['Last_name']);
        $phone = sanitize_text_field($_POST['p_hone']);
        $email = sanitize_email($_POST['e_mail']);
        $room = sanitize_text_field($_POST['r_oom']);
        $date = sanitize_text_field($_POST['d_ate']);

        $wpdb->update(
            $table_name,
            array(
                'First_name' => $first_name,
                'second_name' => $second_name,
                'Last_name' => $last_name,
                'p_hone' => $phone,
                'e_mail' => $email,
                'r_oom' => $room,
                'd_ate' => $date
            ),
            array('id' => $id)
        );

        // Redirect back to View Records
        wp_redirect(admin_url('admin.php?page=view_record'));
        exit;
    }

    // Output the form
    ob_start();
    ?>
    <h2>Edit Record</h2>
    <form method="post">
        <?php wp_nonce_field('edit_record'); ?>
        <label for="First_name">First Name:</label><br>
        <input type="text" id="First_name" name="First_name" value="<?php echo esc_attr($record->First_name); ?>" required><br><br>
        
        <label for="second_name">Second Name:</label><br>
        <input type="text" id="second_name" name="second_name" value="<?php echo esc_attr($record->second_name); ?>" required><br><br>
        
        <label for="Last_name">Last Name:</label><br>
        <input type="text" id="Last_name" name="Last_name" value="<?php echo esc_attr($record->Last_name); ?>" required><br><br>
        
        <label for="p_hone">Phone:</label><br>
        <input type="text" id="p_hone" name="p_hone" value="<?php echo esc_attr($record->p_hone); ?>" required><br><br>
        
        <label for="e_mail">Email:</label><br>
        <input type="email" id="e_mail" name="e_mail" value="<?php echo esc_attr($record->e_mail); ?>" required><br><br>
        
        <label for="r_oom">Room:</label><br>
        <input type="text" id="r_oom" name="r_oom" value="<?php echo esc_attr($record->r_oom); ?>" required><br><br>
        
        <label for="d_ate">Date:</label><br>
        <input type="date" id="d_ate" name="d_ate" value="<?php echo esc_attr($record->d_ate); ?>" required><br><br>
        
        <input type="submit" name="submit" value="Save" class="button button-primary">
        <a href="<?php echo esc_url(admin_url('admin.php?page=view_record')); ?>" class="button">Cancel</a>
    </form>
    <?php
    return ob_get_clean();
}
?>