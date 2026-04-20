<?php
/**
 * zoomy functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package zoomy
 */

if ( ! function_exists( 'zoomy_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function zoomy_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on gull, use a find and replace
	 * to change 'gull' to the name of your theme in all the template files.
	 */
	load_theme_textdomain( 'zoomy', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Enable excerpt support for page
    add_post_type_support( 'page', 'excerpt' );

    /*
     * Let WordPress manage the document title.
     * By adding theme support, we declare that this theme does not use a
     * hard-coded <title> tag in the document head, and expect WordPress to
     * provide it for us.
     */
	add_theme_support( 'title-tag' );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );
    add_theme_support( 'post-formats', array( 'video', 'quote', 'link' ) );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus( array(
		'main_menu'   => esc_html__( 'Main Menu', 'zoomy' ),
	));

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	));

    add_theme_support( 'align-wide' );
    add_theme_support( 'editor-styles' );
    add_editor_style( 'style-editor.css' );
    add_theme_support( 'responsive-embeds' );
}
endif;
add_action( 'after_setup_theme', 'zoomy_setup' );


/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function zoomy_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'zoomy_content_width', 1170 );
}
add_action( 'after_setup_theme', 'zoomy_content_width', 0 );

// Upload SVG Image /
add_filter('upload_mimes', function ($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
});


/**
 * Constants
 * Defining default asset paths
 */
define('ZOOMY_DIR_CSS', get_template_directory_uri().'/assets/css' );
define('ZOOMY_DIR_JS', get_template_directory_uri().'/assets/js' );
define('ZOOMY_DIR_IMG', get_template_directory_uri().'/assets/img' );

/**
 * Enqueue scripts and styles.
 */
require get_template_directory() . '/inc/enqueue.php';


/**
 * Theme's helper functions
 */
require get_template_directory() . '/inc/classes/Zoomy_helper.php';

/**
 * Theme's filters and actions
 */
require get_template_directory() . '/inc/filter_actions.php';

/**
 * Classes
 */
require get_template_directory() . '/inc/classes/Zoomy_Mobile_Nav_Walker.php';
require get_template_directory() . '/inc/classes/Zoomy_Walker_Comment.php';

/**
 * Theme settings
 */
require get_template_directory() . '/options/opt-config.php';

/**
 * Configure one click demo
 */
require get_template_directory() . '/inc/demo_config.php';

/**
 * Required plugins activation
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Required plugins activation
 */
require get_template_directory() . '/inc/plugin_activation.php';

/**
 * Bootstrap Nav Walker
 */
require get_template_directory() . '/inc/classes/Zoomy_Nav_Walker.php';

/**
 * Register Sidebar Areas
 */
require get_template_directory() . '/inc/sidebars.php';





// phone number validation for elementor 

add_action( 'elementor_pro/forms/validation/tel', function( $field, $record, $ajax_handler ) {
// Match this format 123-456-7890
if ( preg_match( '/^\d{6,14}$/', $field['value'] ) !== 1 ) {
$ajax_handler->add_error( $field['id'], 'Please enter a valid Phone number' );
}
}, 10, 3 );

// Remove Quanity Selector from woommerece
function custom_remove_all_quantity_fields( $return, $product ) {return true;}
add_filter( 'woocommerce_is_sold_individually','custom_remove_all_quantity_fields', 10, 2 );

// Change the Buy Now text to Enroll Now
function change_buy_now_button_text( $button_text ) {
    return 'Enroll Now'; // Replace 'New Button Text' with your desired text
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'change_buy_now_button_text' );
add_filter( 'woocommerce_product_add_to_cart_text', 'change_buy_now_button_text' );


 add_filter( 'woocommerce_get_price_html','maybe_hide_price',10,2);
function maybe_hide_price($price_html, $product){
     if( $product->get_price() == 0 && !is_admin() ){
          return ''; //or return 'Any text'
     }
     return $price_html;
 } 
// //Make Woocommerce Email to be send in BCC and CC
// add_filter( 'woocommerce_email_headers', 'codeamend_email_add_cc_bcc', 9999, 3 );
 
// function codeamend_email_add_cc_bcc( $headers, $email_id, $order ) {
//     if ( 'customer_completed_order' == $email_id ) {
//         $headers .= "Cc: Name <mk@staging.prepmedico.com>\r\n"; // Remove if not needed
//         $headers .= "Bcc: Name <karthik@tier2.digital,>\r\n"; // Remove if not needed
// 		  $headers .= "Bcc: Name <priya@tier2.digital>\r\n"; // Remove if not needed
//     }
//     return $headers;
// } 
// 
// 
// hide woocommerce price for vaeration
//Hide “From:$X”
add_filter('woocommerce_get_price_html', 'lw_hide_variation_price', 10, 2);
function lw_hide_variation_price( $v_price, $v_product ) {
$v_product_types = array( 'variable');
if ( in_array ( $v_product->product_type, $v_product_types ) && !(is_shop()) ) {
return '';
}
// return regular price
return $v_price;
}

// Allow alphanumeric characters in WooCommerce pin code fields
function custom_allow_alphanumeric_postcode($fields) {
    $fields['postcode']['validate'] = array('alphanumeric');
    $fields['shipping_postcode']['validate'] = array('alphanumeric');

    return $fields;
}
add_filter('woocommerce_default_address_fields', 'custom_allow_alphanumeric_postcode');

// Add alphanumeric validation rule for post code in woocommerce
function custom_validate_alphanumeric($valid, $value) {
    if ($valid && !preg_match('/^[a-zA-Z0-9]+$/', $value)) {
        $valid = false;
    }
    
    return $valid;
}
add_filter('woocommerce_form_field_valid_alphanumeric', 'custom_validate_alphanumeric', 10, 2);




//make the error come below the text fields
add_filter( 'woocommerce_form_field', 'bbloomer_checkout_fields_in_label_error', 10, 4 );
 
function bbloomer_checkout_fields_in_label_error( $field, $key, $args, $value ) {
   if ( strpos( $field, '</label>' ) !== false && $args['required'] ) {
      $error = '<span class="error" style="display:none">';
      $error .= sprintf( __( '%s is a required field.', 'woocommerce' ), $args['label'] );
      $error .= '</span>';
      $field = substr_replace( $field, $error, strpos( $field, '</label>' ), 0);
   }
   return $field;
}


// change the text of "product" to course in the product table in the Email 
function change_woocommerce_email_text( $translated_text, $text, $domain ) {
    switch ( $translated_text ) {
        case 'Product':
            $translated_text = 'Course/Session';
            break;
    }
    return $translated_text;
}
add_filter( 'gettext', 'change_woocommerce_email_text', 20, 3 );



add_filter( 'woocommerce_email_customer_details_fields', 'custom_email_customer_details_fields', 10, 3 );
function custom_email_customer_details_fields( $fields, $sent_to_admin, $order ) {
    // Change 'billing_address_1' to 'billing_address_2' if needed
    $fields['billing']['address_1']['label'] = 'Billing Address';
    return $fields;
}


//Disable the new user notification sent to the site admin
function smartwp_disable_new_user_notifications() {
 //Remove original use created emails
 remove_action( 'register_new_user', 'wp_send_new_user_notifications' );
 remove_action( 'edit_user_created_user', 'wp_send_new_user_notifications', 10, 2 );
 
 //Add new function to take over email creation
 add_action( 'register_new_user', 'smartwp_send_new_user_notifications' );
 add_action( 'edit_user_created_user', 'smartwp_send_new_user_notifications', 10, 2 );
}
function smartwp_send_new_user_notifications( $user_id, $notify = 'user' ) {
 if ( empty($notify) || $notify == 'admin' ) {
 return;
 }elseif( $notify == 'both' ){
 //Only send the new user their email, not the admin
 $notify = 'user';
 }
 wp_send_new_user_notifications( $user_id, $notify );
}
add_action( 'init', 'smartwp_disable_new_user_notifications' );






add_filter( 'gettext', 'change_woocommerce_return_to_shop_text', 20, 3 );

function change_woocommerce_return_to_shop_text( $translated_text, $text, $domain ) {

        switch ( $translated_text ) {

            case 'Return to shop' :

                $translated_text = __( 'Return to courses', 'woocommerce' );
                break;

        }

    return $translated_text;
}

function hide_libb_if_not_logged_in() {
    if (!is_user_logged_in()) {
        echo '<style>#libb { display: none; }</style>';
    }
}
add_action('wp_head', 'hide_libb_if_not_logged_in');







// function hide_payment_method_based_on_product_css_bank_1() {
//     // Specify the target product IDs
//     $target_product_ids = array(20483, 20475, 20470, 20423, 20418, 20411, 20406, 20814, 20564);

//     // Check if any of the target products are in the cart
//     $cart_has_target_product = false;
//     foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
//         if (in_array($cart_item['product_id'], $target_product_ids)) {
//             $cart_has_target_product = true;
//             break;
//         }
//     }

//     // Output custom CSS to hide the payment method class
//     if ($cart_has_target_product) {
//         echo '<style>.payment_method_bacs { display: none !important; }</style>';
//     }
// }
// add_action('wp_head', 'hide_payment_method_based_on_product_css_bank_1');


function show_register_button_based_on_product() {
    global $product;

    // Check if the current page is a single product page
    if (is_product()) {
        $product_id = $product->get_id();
        $product_categories = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'slugs'));

        // Check if the product belongs to the category "Speciality Based Weekend Viva Sessions"
        if (in_array('speciality-based-weekend-viva-sessions', $product_categories, true)) {
            ?>
            <script type="text/javascript">
                jQuery(document).ready(function ($) {
                    // Show the button with the specific ID for the category
                    $('#CPD_text').show();
                });
            </script>
            <?php
        }
    }
}

add_action('wp_footer', 'show_register_button_based_on_product');




// to make the trems and condtion open in new tab in checkout page
function reialesa_woocommerce_checkout_terms_and_conditions() {
  remove_action( 'woocommerce_checkout_terms_and_conditions', 'wc_terms_and_conditions_page_content', 30 );
}
add_action( 'wp', 'reialesa_woocommerce_checkout_terms_and_conditions' );




function show_session_say_based_on_product_id() {
    global $product;

    // Check if the current page is a single product page and the product ID is 24827
    if (is_product() && $product->get_id() === 20814 ) {
        ?>
        <script type="text/javascript">
            jQuery(document).ready(function ($) {
                // Show the button with ID "register-btn-24827"
                $('#section-say').show();
            });
        </script>
        <?php
    }
}

add_action('wp_footer', 'show_session_say_based_on_product_id');




function show_session_video_based_on_product_id() {
    global $product;

    // Check if the current page is a single product page and the product ID is 24827
    if (is_product() && $product->get_id() === 24827 ) {
        ?>
        <script type="text/javascript">
            jQuery(document).ready(function ($) {
                // Show the button with ID "register-btn-24827"
                $('#section-video').show();
            });
        </script>
        <?php
    }
}

add_action('wp_footer', 'show_session_video_based_on_product_id');






// Country code for United Kingdom defaukt to UK
add_filter( 'default_checkout_billing_country', 'set_default_checkout_country' );

function set_default_checkout_country() {
    return 'GB'; // Country code for United Kingdom
}

add_filter('woocommerce_get_availability_text', 'themeprefix_change_soldout', 10, 2 );



/**
* Change Sold Out Text to Something Else
*/
function themeprefix_change_soldout ( $text, $product) {
if ( !$product->is_in_stock() ) {
$text = '<div class="Registration">Registration Closed </div>';
}
return $text;
}

///////// End here //////////////////

// Custom code to calculate tax only for IN
add_action('wp_footer', 'custom_calculate_price_including_tax_script');

function custom_calculate_price_including_tax_script() {
    if (is_checkout() && !is_wc_endpoint_url()) { ?>
        <script type="text/javascript">
            jQuery(function($) {
                // Function to recalculate cart totals when country is changed
                $('select#billing_country').change(function(){
                    var country = $(this).val();
                    if(country === 'IN') {
                        $('body').trigger('update_checkout');
                    }
                });
            });
        </script>
    <?php }
}






// change subject of admin 
// Hook into the WooCommerce new order email subject

add_filter( 'woocommerce_email_subject_new_order', 'custom_new_order_email_subject', 10, 2 );

function custom_new_order_email_subject( $subject, $order ) {
    // Ensure we have a valid order object
    if ( ! is_a( $order, 'WC_Order' ) ) {
        return $subject;
    }

    $products = array();

    // Loop through each item in the order
    foreach ( $order->get_items() as $item_id => $item ) {
        $product = $item->get_product();

        if ( $product ) {
            // Get the product name and strip HTML tags
            $product_name = wp_strip_all_tags( $product->get_name() );
            $products[] = $product_name;
        }
    }

    // Remove duplicate product names
    $products = array_unique( $products );

    if ( ! empty( $products ) ) {
        // Convert the products array to a comma-separated string
        $products_list = implode( ', ', $products );

        // Customize the subject line format
        // Example: "New Order (#1234) - Product A, Product B"
        $subject .= ' - ' . $products_list;
    }

    return $subject;
}

// Ends Here





// // Email for New Orders Brochure 
// add_filter( 'woocommerce_email_attachments', 'custom_attach_pdf_to_emails', 10, 4 );

// function custom_attach_pdf_to_emails( $attachments, $email_id, $order, $email ) {
//     // Ensure $order is a valid WC_Order object
//     if ( ! $order instanceof WC_Order ) {
//         return $attachments;
//     }

//     // List of email IDs for customer notifications
//     $customer_emails = array( 
//         'customer_on_hold_order', 
//         'customer_processing_order', 
//         'customer_completed_order', 
//         'customer_invoice', 
//         'customer_refunded_order'
//     );

//     // Exit if it's not a customer email
//     if ( ! in_array( $email_id, $customer_emails ) ) {
//         return $attachments;
//     }

//     // Initialize variables
//     $upload_dir = wp_upload_dir();
//     $frcs_vasc_pdf = $upload_dir['basedir'] . "/2024/12/9th-FRCS-JCIE_JSCFE-General-Surgery-Section-2-Course-Brochure.pdf"; // Update the path for "FRCS – VASC"
//     $default_pdf = $upload_dir['basedir'] . "/2024/08/8th-FRCS-Course-Brochure-2.pdf";

//     // Check products in the order
//     $has_frcs_vasc_product = false;

//     foreach ( $order->get_items() as $item ) {
//         $product_id = $item->get_product_id();
//         $product_categories = wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'names' ) );

//         if ( in_array( 'FRCS – VASC', $product_categories ) ) {
//             $has_frcs_vasc_product = true;
//             break;
//         }
//     }

//     // Attach appropriate PDF based on product category
//     if ( $has_frcs_vasc_product ) {
//         $attachments[] = $frcs_vasc_pdf;
//     } else {
//         $attachments[] = $default_pdf;
//     }

//     return $attachments;
// }

// Email Ends Here 



// Custom code to added to Close Regisrtations on added Date
// Hook to check product expiration on each page load
add_action('woocommerce_before_single_product', 'check_product_expiration_status');
function check_product_expiration_status() {
    global $post;
    if (!$post || $post->post_type !== 'product') {
        return;
    }

    // Get the expiration date for the product
    $expiration_date = get_post_meta($post->ID, '_expiration_date', true);
    
    if ($expiration_date) {
        // Convert dates to timestamps for accurate comparison
        $current_timestamp = strtotime(current_time('Y-m-d')); // Use WP's current_time instead of PHP's date
        $expiration_timestamp = strtotime($expiration_date);

        // Only mark out of stock if current date is after the expiration date
        if ($current_timestamp > $expiration_timestamp) {
            // Product has expired
            $product = wc_get_product($post->ID);
            if ($product->is_type('variable')) {
                // For variable product, get all variations and update each one to out of stock
                $variations = $product->get_children();
                foreach ($variations as $variation_id) {
                    wc_update_product_stock_status($variation_id, 'outofstock');
                }
            }
            wc_update_product_stock_status($post->ID, 'outofstock');
        } else {
            // Product has not expired yet
            $product = wc_get_product($post->ID);
            if ($product->is_type('variable')) {
                // For variable product, get all variations and update each one to in stock
                $variations = $product->get_children();
                foreach ($variations as $variation_id) {
                    wc_update_product_stock_status($variation_id, 'instock');
                }
            }
            wc_update_product_stock_status($post->ID, 'instock');
        }
    }
}

// Add custom field to set Expiration Date
add_action('woocommerce_product_options_general_product_data', 'custom_expiration_date_field');
function custom_expiration_date_field() {
    woocommerce_wp_text_input([
        'id'          => '_expiration_date',
        'label'       => __('Expiration Date', 'woocommerce'),
        'placeholder' => 'YYYY-MM-DD',
        'desc_tip'    => true,
        'description' => __('Set the date when this product should be marked as sold out.'),
        'type'        => 'date',
    ]);
}

// Save the expiration date with validation
add_action('woocommerce_process_product_meta', 'save_custom_expiration_date_field');
function save_custom_expiration_date_field($post_id) {
    $expiration_date = isset($_POST['_expiration_date']) ? sanitize_text_field($_POST['_expiration_date']) : '';
    
    // Validate date format
    if (!empty($expiration_date) && strtotime($expiration_date) === false) {
        return; // Invalid date format
    }
    
    update_post_meta($post_id, '_expiration_date', $expiration_date);
}



///////////// Ends Here Custom code to added to Close Regisrtations on added Date /////////////////


//to make frcs products add to cart work as  product deatils page 
add_filter('woocommerce_loop_add_to_cart_link', 'custom_change_add_to_cart_button', 10, 2);

function custom_change_add_to_cart_button($button, $product) {
    // Check if the current page is "/frcs-general-surgery-new/"
    if (is_page() && get_queried_object()->post_name === 'frcs-general-surgery-new' || get_queried_object()->post_name === '8th-frcs-course'  ) {
        // Get the product's details page URL
        $product_url = get_permalink($product->get_id());

        // Create a "View Details" button
        $button = '<a class="button view-details" href="' . esc_url($product_url) . '">View Details</a>';
    }

    return $button;
}



//biling Category for checkout
add_action('woocommerce_after_checkout_form', 'add_categories_to_input_field');
function add_categories_to_input_field() {
    if (is_checkout() && WC()->cart) {
        $categories = array();

        // Get cart items
        foreach (WC()->cart->get_cart() as $cart_item) {
            $product_id = $cart_item['product_id'];

            // Get categories for each product
            $product_categories = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'names'));
            $categories = array_merge($categories, $product_categories);
        }

        // Remove duplicate categories
        $categories = array_unique($categories);

        // Create comma-separated list
        $categories_string = implode(', ', $categories);

        // Add JavaScript to populate the input field
        ?>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                var categoriesField = document.getElementById('categories');
                if (categoriesField) {
                    categoriesField.value = <?php echo json_encode($categories_string); ?>;
                }
            });
        </script>
        <?php
    }
}


//Email for FRCS VASC Admin
// add_filter('woocommerce_email_headers', 'add_cc_to_new_order_email', 10, 3);

// function add_cc_to_new_order_email($headers, $email_id, $order) {
//     // Only add CC for the new order email
//     if ($email_id === 'new_order') {
//         // Check if the order contains a product from the category 'FRCS – VASC'
//         $has_target_category = false;
//         foreach ($order->get_items() as $item) {
//             $product_id = $item->get_product_id();
//             if (has_term('FRCS – VASC', 'product_cat', $product_id)) {
//                 $has_target_category = true;
//                 break;
//             }
//         }

//         // Add CC email if the category matches
//         if ($has_target_category) {
//             $cc_email = 'Shoaib.saq@gmail.com';
//             $headers .= 'Cc: ' . $cc_email . "\r\n";
//         }
//     }
//     return $headers;
// }







// INSTA Carasousel//////////////////////////////////////////////

function dynamic_instagram_carousel_shortcode() {
    // Enqueue Swiper library
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', [], null, true);

    // Google Sheet CSV URL (ensure it's publicly accessible)
    $sheet_url = 'https://docs.google.com/spreadsheets/d/e/2PACX-1vSFKIDZOr5PRFfZOgThW8pNd-Gxy9HE2eOcFt5ZcirwCC9TgT5cLsvSoA-9lN8_FwzY_JqlkMLeTMJD/pub?output=csv';

    // Fetch file paths from Google Sheet
    $response = wp_remote_get($sheet_url);

    if (is_wp_error($response)) {
        return 'Error fetching Instagram links';
    }

    $body = wp_remote_retrieve_body($response);
    $rows = array_filter(explode("\n", $body)); 

    $content_links = [];
    foreach ($rows as $row) {
        $data = str_getcsv($row);
        $file_path = trim($data[0]);

        // Convert Google Drive links to direct image links
        if (strpos($file_path, 'drive.google.com') !== false) {
            if (preg_match('/file\/d\/(.*?)\/view/', $file_path, $matches)) {
                $file_id = $matches[1];
                $file_path = 'https://lh3.googleusercontent.com/d/' . $file_id . '=s1024'; // High resolution
                // Alternative: $file_path = 'https://drive.google.com/uc?export=view&id=' . $file_id;
            }
        }

        // Exclude videos by checking for ".mp4" in the URL
        if (strpos($file_path, '.mp4') === false) {
            $content_links[] = $file_path;
        }
    }

    $content_links = array_reverse($content_links);
    // Limit to maximum 6 items
    $content_links = array_slice($content_links, 0, 6);
    
    ob_start();
    ?>
    <div class="swiper instagram-carousel">
        <div class="swiper-wrapper">
            <?php foreach ($content_links as $url): ?>
                <div class="swiper-slide">
                    <img src="<?php echo esc_url($url); ?>" alt="Instagram Content" loading="lazy" style="width: 100%; height: auto; max-height: 500px; object-fit: contain;">
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const swiper = new Swiper('.instagram-carousel', {
            slidesPerView: 1,
            spaceBetween: 10,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            speed: 1000,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            grabCursor: true,
            breakpoints: {
                640: { slidesPerView: 1, spaceBetween: 20 },
                1024: { slidesPerView: 1, spaceBetween: 30 }
            }
        });
    });
    </script>
    <?php

    return ob_get_clean();
}
add_shortcode('instagram_carousel', 'dynamic_instagram_carousel_shortcode');


/////////////////////////// Ends here//////////////////////////



function floating_whatsapp_button() {
    ?>
    <style>
        .whatsapp-float {
            position: fixed;
            bottom: 95px;
            right: 20px;
            background-color: #25d366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.3);
            text-decoration: none;
            font-size: 30px;
            z-index: 1000;
        }

        .whatsapp-float:hover {
            background-color: #1ebe57;
        }
    </style>
    
    <a href="https://wa.me/+447927802018" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <?php
}
add_action('wp_footer', 'floating_whatsapp_button');




/**
 to Make the Order Confirmation mail to come as bcc for the admins 
 */
 
add_filter('woocommerce_email_headers', 'add_bcc_to_completed_order_email', 9999, 3);

function add_bcc_to_completed_order_email($headers, $email_id, $order) {
    // Only apply to "customer_completed_order" emails and not in admin
    if ('customer_completed_order' === $email_id && !is_admin()) {
        // List of BCC emails (comma-separated)
        $bcc_emails = 'mk@staging.prepmedico.com,shoaib@tier2.digital,support@staging.prepmedico.com';
        
        // Add BCC header
        $headers .= 'Bcc: ' . $bcc_emails . "\r\n";
    }
    return $headers;
}


/**
 * Remove Rank Math SEO Details column from WooCommerce products admin
 */
add_filter('manage_product_posts_columns', 'remove_rank_math_seo_column', 20);
function remove_rank_math_seo_column($columns) {
    if (isset($columns['rank_math_seo_details'])) {
        unset($columns['rank_math_seo_details']);
    }
    return $columns;
}



// Add GTM script to the head
add_action('wp_head', 'add_gtm_head_script');
function add_gtm_head_script() {
    ?>
    <!-- Google Tag Manager -->
    <script>
    (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-TTPVG9TS');
    </script>
    <!-- End Google Tag Manager -->
    <?php
}

// Add GTM noscript right after opening <body>
add_action('wp_body_open', 'add_gtm_body_noscript');
function add_gtm_body_noscript() {
    ?>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TTPVG9TS"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php
}




// Function to calculate price including tax for India
add_action('woocommerce_before_calculate_totals', 'custom_calculate_price_including_tax');

function custom_calculate_price_including_tax($cart) {
    
 $cart = WC()->cart;
	// Get the customer's billing address country
    $customer_country = WC()->customer->get_billing_country();

    // Check if the customer's country is India
    if ($customer_country === 'IN') {
        foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
            $product = $cart_item['data'];
            $price_excluding_tax = $product->get_price(); // Get the price exclusive of tax
            
            // Calculate the price including tax (considering 18% tax rate for India)
            $price_including_tax = $price_excluding_tax /(1+ 0.18); // 18% tax rate
            
            // Set the new price including tax
            $cart_item['data']->set_price($price_including_tax);

		
        }
    }
}
add_action('woocommerce_save_cart_action','custom_calculate_price_including_tax')
	
?>