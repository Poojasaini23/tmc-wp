<?php 
/**
 * Template Name: Export TMC Form Data
 */
get_header();

// Check if the user is logged in
if (is_user_logged_in()) {
    ?>
    <section class="form_export my-5">
        <?php echo do_shortcode("[export_tmc_form_data]"); ?>
    </section>
    <?php
} else {
    ?>
    <script>
        alert("not logged in");
        window.location.href = "https://themigration.company/";
    </script>
    <?php
    // If the user is not logged in, redirect them to the login page
    wp_redirect("https://themigration.company/");
}

get_footer();