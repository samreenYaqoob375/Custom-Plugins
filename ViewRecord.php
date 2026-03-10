<?php
/*
Plugin Name: View Record Plugin
Plugin URI: http://yourwebsite.com/
Description: Displays hotel booking records with Edit and Delete functionality.
Version: 1.1
Author: Your Name
Author URI: http://yourwebsite.com/
*/

// Create a shortcode to display the records
function view_record_shortcode() {
    global $wpdb;

    // Check if the user is an admin
    if (!current_user_can('administrator')) {
        return '<p>You do not have permission to view this page.</p>';
    }

    // Correctly reference the table with prefix
    $table_name = 'hotelbooking';  // No prefix, as the table name is directly `hotelbooking`

    // Query to get all records from hotelbooking table
    $results = $wpdb->get_results("SELECT * FROM $table_name");

    // Check if results are returned
    if (empty($results)) {
        return '<p>No records found.</p>';
    }

    // Start the table and display records
    $output = '<table border="1" cellpadding="10" cellspacing="0" style="width: 100%; text-align: left;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Second Name</th>
                        <th>Last Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>';

    // Loop through records and display each in a table row
    foreach ($results as $row) {
        $output .= '<tr>
                        <td>' . esc_html($row->id) . '</td>
                        <td>' . esc_html($row->First_name) . '</td>
                        <td>' . esc_html($row->second_name) . '</td>
                        <td>' . esc_html($row->Last_name) . '</td>
                        <td>' . esc_html($row->p_hone) . '</td>
                        <td>' . esc_html($row->e_mail) . '</td>
                        <td>' . esc_html($row->r_oom) . '</td>
                        <td>' . esc_html($row->d_ate) . '</td>
                        <td>
                            <a href="' . home_url('/edit-form/?id=' . $row->id) . '" class="button">Edit</a>
                            <a href="#" onclick="confirmDelete(' . esc_attr($row->id) . ')" class="button" style="color: red;">Delete</a>
                        </td>
                    </tr>';
    }

    $output .= '</tbody></table>';

    // JavaScript for confirmation before delete
    $output .= '
    <script type="text/javascript">
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this record?")) {
                window.location.href = "' . admin_url('admin.php?page=view_record&delete=') . '" + id;
            }
        }
    </script>';

    return $output;
}

// Register the shortcode
add_shortcode('view_record', 'view_record_shortcode');

// Handle Delete Action (Edit removed, as it's now handled by the frontend Edit Record plugin)
// function handle_edit_delete_actions() {
//     global $wpdb;

//     // Check if user is an admin
//     if (!current_user_can('administrator')) {
//         return;
//     }

//     // Delete action
//     if (isset($_GET['delete'])) {
//         $id = intval($_GET['delete']);
//         $table_name = 'hotelbooking'; // No prefix
        
//         // Delete the record
//         $wpdb->delete($table_name, array('id' => $id));

//         // Redirect back to the records page after deletion
//         wp_redirect(admin_url('admin.php?page=view_record'));
//         exit;
//     }
// }
// add_action('admin_init', 'handle_edit_delete_actions');

// Create Admin Menu for the Plugin
function view_record_plugin_menu() {
    add_menu_page(
        'View Records',            // Page Title
        'View Records',            // Menu Title
        'manage_options',          // Capability
        'view_record',             // Menu Slug
        'view_record_page',        // Function to display the page content
        'dashicons-visibility'     // Icon
    );
}
add_action('admin_menu', 'view_record_plugin_menu');

// Display the records page
function view_record_page() {
    ?>
    <div class="wrap">
        <h1>View Hotel Booking Records</h1>
        <?php echo do_shortcode('[view_record]'); ?>
    </div>
    <?php
}