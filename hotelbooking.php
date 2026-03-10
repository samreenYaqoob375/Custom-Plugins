<?php
/*
Plugin Name: Hotel Booking Plugin
Plugin URI: http://yourwebsite.com/
Description: This plugin creates a table to store hotel booking form data.
Version: 1.1
Author: Your Name
Author URI: http://yourwebsite.com/
*/

// Hook to create the table when the plugin is activated
function hotelbooking_plugin_activation() {
    global $wpdb;

    // Set the table name directly without prefix
    $table_name = 'hotelbooking';

    // SQL query to create the table if it doesn't exist
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id INT(11) NOT NULL AUTO_INCREMENT,
        First_name VARCHAR(255) NOT NULL,
        second_name VARCHAR(255) NOT NULL,
        Last_name VARCHAR(255) NOT NULL,
        p_hone VARCHAR(255) NOT NULL,
        e_mail VARCHAR(255) NOT NULL,
        r_oom VARCHAR(255) NOT NULL,
        d_ate VARCHAR(255) NOT NULL,
        PRIMARY KEY (id)
    );";

    // Check if the table exists, and if not, create it
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);  // This ensures the table is created, and if it already exists, the script will skip it.
}

// Hook the plugin activation to create the table
register_activation_hook(__FILE__, 'hotelbooking_plugin_activation');

// Removed the form submission handling to avoid duplication with the form plugin
?>