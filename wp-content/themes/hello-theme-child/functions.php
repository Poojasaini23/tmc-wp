<?php

/**
 * Theme functions and definitions.
 *
 * For additional information on potential customization options,
 * read the developers' documentation:
 *
 * https://developers.elementor.com/docs/hello-elementor-theme/
 *
 * @package HelloElementorChild
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

define('HELLO_ELEMENTOR_CHILD_VERSION', '2.0.0');

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function hello_elementor_child_scripts_styles()
{

    wp_enqueue_style(
        'hello-elementor-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        [
            'hello-elementor-theme-style',
        ],
        HELLO_ELEMENTOR_CHILD_VERSION
    );

    wp_enqueue_style('bootstrap-basic', get_stylesheet_directory_uri() . '/assets/css/bootstrap.min.css');
    wp_enqueue_style('slick-theme-css', get_stylesheet_directory_uri() . '/assets/css/slick-theme.css');
    wp_enqueue_style('slick-css', get_stylesheet_directory_uri() . '/assets/css/slick.css');
    wp_enqueue_style('font-awesome-icon-site', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css');
    wp_enqueue_style('basic-style-name', get_stylesheet_uri());

    wp_enqueue_script('jquery-min-js', get_stylesheet_directory_uri() . '/assets/js/jquery-1.11.0.min.js', array(), false, true);
    wp_enqueue_script('jquery-migrate-js', get_stylesheet_directory_uri() . '/assets/js/jquery-migrate.min.js', array(), false, true);
    wp_enqueue_script('bootstrap-popper-js', get_stylesheet_directory_uri() . '/assets/js/popper.min.js', array(), false, true);
    wp_enqueue_script('bootstrap-min-js', get_stylesheet_directory_uri() . '/assets/js/bootstrap.min.js', array(), false, true);
    wp_enqueue_script('slick-min-js', get_stylesheet_directory_uri() . '/assets/js/slick.min.js', array(), false, true);
    wp_enqueue_script('custom-js', get_stylesheet_directory_uri() . '/assets/js/customjs.js', array(), false, true);
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_scripts_styles', 20);


function recruitment_steps_callback()
{
    ob_start();
    include get_stylesheet_directory() . '/recuritment_steps.php';
    return ob_get_clean();
}
add_shortcode("recruitment_steps", "recruitment_steps_callback");

function language_steps_callback()
{
    ob_start();
    include get_stylesheet_directory() . '/language_steps.php';
    return ob_get_clean();
}
add_shortcode("language_steps", "language_steps_callback");


// Custom TMC Form

function scratchcode_create_payment_table()
{
    global $wpdb;

    $charset_collate = $wpdb->get_charset_collate();

    // Display TMC Table
    $tmc_table_form = $wpdb->prefix . "tmc_data";
    $tmc_table = "CREATE TABLE IF NOT EXISTS $tmc_table_form (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        fname varchar(255) NULL,
        lname varchar(255) NULL,
        email varchar(255) NULL,
        phone_number varchar(255) NULL,
        areyou_a varchar(255) NULL,
        company_name varchar(255) NULL,
        corporate_enquiry_form varchar(255) NULL,
        country_employment varchar(255) NULL,
        corporate_message varchar(255) NULL,
        corporate_select_language varchar(255) NULL,
        specific_language varchar(255) NULL,
        corporate_select_language_level varchar(255) NULL,
        individual_enquiry varchar(255) NULL,
        work_experience varchar(255) NULL,
        highest_education varchar(255) NULL,
        upload_resume varchar(255) NULL,
        individual_select_language varchar(255) NULL,
        individual_specific_language varchar(255) NULL,
        individual_select_language_level varchar(255) NULL,
        learning_goal varchar(255) NULL,
        created_at datetime NOT NULL,
        updated_at datetime NOT NULL,
        PRIMARY KEY id (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($tmc_table);

    // Image sideload code removed – no image will be auto-uploaded now.
}


add_action('init', 'scratchcode_create_payment_table');


// Define the base directory path
$base_directory = get_template_directory() . '/Emp_documents/';

// Create subdirectories for the current date (yy-mm-dd)
$current_date = date('yy-mm-dd');
$current_date_directory = $base_directory . $current_date . '/';

if (!file_exists($current_date_directory)) {
    wp_mkdir_p($current_date_directory); // Create the directory if it doesn't exist
}



function custom_upload_endpoint()
{
    register_rest_route(
        'custom/v1',
        '/upload',
        array(
            'methods' => 'POST',
            'callback' => 'handle_file_upload',
        )
    );
}
add_action('rest_api_init', 'custom_upload_endpoint');


function handle_file_upload($request)
{
    // You can access the uploaded files using the $request object
    $files = $request->get_file_params();

    // Check if files were uploaded
    if (empty($files)) {
        return new WP_Error('no_file', 'No files were uploaded.', array('status' => 400));
    }

    // Check if the 'emp_documents' subdirectory exists
    $base_directory = get_template_directory() . '/Emp_documents/';
    $current_date = date('yy-mm-dd');
    $current_date_directory = $base_directory . $current_date . '/';

    if (!file_exists($current_date_directory)) {
        wp_mkdir_p($current_date_directory); // Create the directory if it doesn't exist
    }

    // Handle each file here
    foreach ($files as $file_key => $file) {
        // Generate a unique filename (you can use a timestamp or a random string)
        $unique_filename = uniqid() . '_' . $file['name'];

        // Move the uploaded file to the appropriate directory with the unique filename
        move_uploaded_file($file['tmp_name'], $current_date_directory . $unique_filename);

        // Get the file path
        $file_path = $current_date_directory . $unique_filename;

        // Get the base URL of your WordPress site
        $base_url = site_url();

        // Create the complete URL
        $file_url = get_template_directory_uri() . '/Emp_documents/' . $current_date . '/' . $unique_filename;

        // You can return the file URL in the response
        return array('message' => 'File uploaded successfully.', 'file_url' => $file_url);
    }
}


// TMC Form Store
function tmc_form_data_route()
{
    register_rest_route(
        'custom/v1',
        '/tmc-form',
        array(
            'methods' => 'POST',
            'callback' => 'tmc_form_submission'
        )
    );
}

add_action('rest_api_init', 'tmc_form_data_route');

function tmc_form_submission($request)
{
    $params = $request->get_json_params(); // Get the submitted data
    $form_data = $_POST['tmc_form_data_updated'];


    $currtime = current_time('mysql');

    // Fetch the column names of the custom table
    global $wpdb;
    $table_name = $wpdb->prefix . 'tmc_data';
    $column_names = $wpdb->get_col("DESC " . $table_name);

    // Initialize an empty array to store the data to be inserted
    $insert_data = [];

    // Loop through the form data and only add values for existing columns
    foreach ($form_data as $key => $value) {
        if (in_array($key, $column_names)) {
            $insert_data[$key] = $value;
        }
    }

    // Add created_at and updated_at if they are columns in the table
    if (in_array('created_at', $column_names)) {
        $insert_data['created_at'] = $currtime;
    }
    if (in_array('updated_at', $column_names)) {
        $insert_data['updated_at'] = $currtime;
    }

    // print_r($insert_data);

    // Insert the filtered data into the custom table
    $wpdb->insert($table_name, $insert_data);

    // Send email notification
    $to = 'contact@themigration.company';
    $from = '<wordpress@themigration.company>';
    $subject = 'Corporate Enquiry and Candidate Enquiry Form';
    $headers =  'From: ' . $from;
    $message = '';
    $message .= '';
    foreach ($insert_data as $key => $value) {
        $message .= ucfirst(str_replace('_', ' ', $key)) . ': ' . $value . "\n";
    }

    // error_log('Form data inserted successfully');
    $mail_sent = mail($to, $subject, $message, $headers, $from);

    return array(
        "message" => "Data successfully inserted",
        "status_code" => 200,
        "mail_sent" => $mail_sent,
        "curr_time" => $currtime,
        // "mail_message" => $message
    );
}



function export_tmc_form_data_csv_callback()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'tmc_data';

    // Define a mapping of database column names to custom column names
    $column_mapping = array(
        'id' => 'Record ID',
        'fname' => 'First Name',
        'lname' => 'Last Name',
        'email' => 'Email id',
        'phone_number' => 'Phone number',
        'areyou_a' => 'Person Role',
        'company_name' => 'Company Name',
        'corporate_enquiry_form' => 'Enquiry Type',
        'country_employment' => 'Country',
        'corporate_message' => 'Message',
        'corporate_select_language' => 'Selected Language',
        'specific_language' => 'Specific Language',
        'corporate_select_language_level' => 'Language Level',
        'individual_enquiry' => 'Enquiry Type',
        'work_experience' => 'Work Experience',
        'highest_education' => 'Highest Education',
        'individual_user_resume' => 'Resume',
        'individual_select_language' => 'Selected Language',
        'individual_specific_language' => 'Specific Language',
        'individual_select_language_level' => 'Language Leven',
        'learning_goal' => 'Learning Goal',
        'created_at' => 'Created At',
        'updated_at' => 'Updated At',
    );

    // Prepare the SQL query to fetch data from the custom table
    $query = "SELECT * FROM $table_name";

    // Execute the query
    $results = $wpdb->get_results($query, ARRAY_A);

    // Set the CSV filename
    $csv_filename = 'employee_data.csv';

    // Set the HTTP headers to force download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $csv_filename . '"');

    // Create a file pointer connected to the output stream
    $output = fopen('php://output', 'w');

    // Set the CSV header using custom column names
    $csv_header = array_values($column_mapping);
    fputcsv($output, $csv_header);

    // Output the data rows with custom column names
    foreach ($results as $row) {
        // Map database column names to custom column names
        $custom_row = array();
        foreach ($column_mapping as $db_column => $custom_column) {
            $custom_row[] = $row[$db_column];
        }
        fputcsv($output, $custom_row);
    }

    // Close the file pointer
    fclose($output);

    // Exit to prevent WordPress from rendering anything else
    exit;
}
add_action('admin_post_export_tmc_form_data_csv', 'export_tmc_form_data_csv_callback');
add_action('admin_post_nopriv_export_tmc_form_data_csv', 'export_tmc_form_data_csv_callback');

function export_tmc_form_data_callback()
{
    if (is_user_logged_in()) {
        ob_start();
?>
        <a href="<?php echo esc_url(admin_url('admin-post.php?action=export_tmc_form_data_csv')); ?>" class="btn btn-success">Export
            TMC Data as CSV</a>
    <?php
        return ob_get_clean();
    } else {
    ?>
        <script>
            alert("not logged in");
            window.location.href = "https://themigration.company/";
        </script>
<?php
        wp_redirect("https://themigration.company/");
    }
}
add_shortcode('export_tmc_form_data', 'export_tmc_form_data_callback');
