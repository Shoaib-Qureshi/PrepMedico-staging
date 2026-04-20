<?php
/**
 * Zoomy theme helper functions and resources
 */

class Zoomy_Helper_Class {
    /**
	 * Hold an instance of Zoomy_Helper_Class class.
	 * @var Zoomy_Helper_Class
	 */
	protected static $instance = null;

	/**
	 * Main Zoomy_Helper_Class instance.
	 * @return Zoomy_Helper_Class - Main instance.
	 */
	public static function instance() {

		if ( null == self::$instance ) {
			self::$instance = new Zoomy_Helper_Class();
		}

		return self::$instance;
	}

    /**
     * Website Logo
     */
    public function logo() {
        $opt = get_option( 'zoomy_opt' );
        $main_logo = isset($opt['main_logo']['url']) ? $opt['main_logo'] ['url'] : '';
        ?>
        <a class="brand-logo" href="<?php echo esc_url(home_url('/')); ?>">
            <?php
            if ( !empty($main_logo) ) : ?>
            <img src="<?php echo esc_url($main_logo) ?>" alt="<?php bloginfo('name'); ?>">
            <?php
            else: ?>
            <h3 class="mt-0 mb-0"> <?php echo get_bloginfo( 'name' ) ?> </h3>
            <?php endif;
        echo '</a>';
    }


    /**
     * Website Hamburger Logo
     */
    public function hamburger_logo() {
        $opt = get_option( 'zoomy_opt' );
        $hamburger_logo = isset($opt['hamburger_logo']['url']) ? $opt['hamburger_logo'] ['url'] : '';
        ?>
        <a class="hamburger-logo" href="<?php echo esc_url(home_url('/')); ?>">
            <?php
            if ( !empty($hamburger_logo) ) : ?>
            <img src="<?php echo esc_url($hamburger_logo) ?>" alt="<?php bloginfo('name'); ?>">
            <?php
            else: ?>
            <h3 class="mt-0 mb-0"> <?php echo get_bloginfo( 'name' ) ?> </h3>
            <?php endif;
        echo '</a>';
    }

    // Banner Title
    function banner_title() {
        if ( is_page() ) {
            the_title();
        } elseif( is_singular('lp_course') ) {
            $opt = get_option( 'zoomy_opt' );
            $course_single_title = isset($opt['course_single_title']) ? $opt['course_single_title'] : __('Course Details', 'zoomy');
            echo esc_html( $course_single_title );
        } elseif( is_search() ) {
            esc_html_e( 'Search result for: "', 'zoomy' ); echo get_search_query().'"';
        }
    }

    // Blog Title
    function blog_title() {
        $opt = get_option('zoomy_opt');
        if ( is_home() ) {
            $blog_title = !empty($opt['blog_title']) ? $opt['blog_title'] : __( 'News', 'zoomy' );
            echo wp_kses_post($blog_title);
        } elseif( is_category() ) {
            single_cat_title();
        } elseif( is_archive() ) {
            the_archive_title();
        } elseif( is_search() ) {
            esc_html_e( 'Search result for: "', 'zoomy' ); echo get_search_query().'"';
        }
    }

    /** Render Meta CSS value
    *
    * @param $handle
    * @param $css_items
    */
     function meta_css_render( $handle, $css_items ) {
         $dynamic_css = '';
         $opt = get_option( 'zoomy_opt' );

         if ( function_exists('get_field') ) {
             $keys = array_keys($css_items);
             for ( $i = 0; $i < count($css_items); $i++ ) {
                 $split_id = explode('__', $keys[$i]);
                 $meta_id = $split_id[0];
                 $append = !empty($split_id[1]) ? $split_id[1] : '';
                 $meta_value = get_field($meta_id);
                 if ( !empty($meta_value) ) {
                     $css_i = 1;
                     foreach ( $css_items[$keys[$i]] as $property => $selector ) {
                         $css_output = "$selector {";
                         $css_output .= "$property: $meta_value$append;";
                         $css_output .= "}";
                         $dynamic_css .= $css_output;
                         $css_i++;
                     }
                 }
             }
         }

        $page_title_bg = function_exists('get_field') ? get_Field('banner_image') : '';
        $course_banner = isset($opt['course_banner']['background-image']) ? $opt['course_banner']['background-image'] : '';
        $course_bgclor = isset($opt['course_banner']['background-color']) ? $opt['course_banner']['background-color'] : '';
         if(!empty($page_title_bg['url']) ){
    	    $dynamic_css .= ".page-title-area{background-image:url({$page_title_bg['url']})}";
         }
         if(!empty($course_banner || $course_bgclor) ){
    	    $dynamic_css .= "section.page-title-area.course-title-area{background-color:{$course_bgclor}}";
    	    $dynamic_css .= "section.page-title-area.course-title-area{background-image:url({$course_banner})}";
         }

         if ( !empty($opt['custom_css']) ) {
    	    $dynamic_css .= $opt['custom_css'];
         }

        wp_add_inline_style( $handle, $dynamic_css );
     }

     /**
     * Pagination
     **/
    function pagination() {
        the_posts_pagination(array(
            'screen_reader_text' => esc_html__( 'Pages:', 'zoomy' ),
            'prev_text'          => '<i class="far fa-chevron-left"></i>',
            'next_text'          => '<i class="far fa-chevron-right"></i>'
        ));
    }

    /**
    * Day link to archive page
    **/
    function day_link() {
        $archive_year   = get_the_time( 'Y' );
        $archive_month  = get_the_time( 'm' );
        $archive_day    = get_the_time( 'd' );
        echo get_day_link( $archive_year, $archive_month, $archive_day);
    }

    /**
     * Post's excerpt text
     *
     * @param $settings_key
     * @param bool $echo
     *
     * @return string
     **/
    function excerpt($settings_key, $echo = true) {
        $opt = get_option( 'zoomy_opt' );
        $blog_layout_opt = !empty( $opt['blog_layout'] ) ? $opt['blog_layout'] : 'list';
        $blog_layout = !empty( $_GET['blog_layout'] ) ? $_GET['blog_layout'] : $blog_layout_opt;
        $excerpt_limit = !empty( $opt[$settings_key] ) ? $opt[$settings_key] : 40;

        $post_excerpt = get_the_excerpt();
        $excerpt = (strlen(trim($post_excerpt)) != 0) ? wp_trim_words(get_the_excerpt(), $excerpt_limit, '') : wp_trim_words(get_the_content(), $excerpt_limit, '');
        if(  $echo == true ) {
            echo wp_kses_post(wpautop($excerpt));
        } else {
            return wp_kses_post(wpautop($excerpt));
        }
    }

    /**
     * Course's excerpt text
     *
     * @param $settings_key
     * @param bool $echo
     *
     * @return string
     **/
    function courses_excerpt($settings_key, $echo = true) {

        $excerpt_limit = 11;

        $post_excerpt = get_the_excerpt();
        $excerpt = (strlen(trim($post_excerpt)) != 0) ? wp_trim_words(get_the_excerpt(), $excerpt_limit, '') : wp_trim_words(get_the_content(), $excerpt_limit, '');
        if(  $echo == true ) {
            echo '<p class="mb-20">'.wp_kses_post($excerpt).'</p>';
        } else {
            echo '<p class="mb-20">'.wp_kses_post($excerpt).'</p>';
        }
    }

    /**
     * Post author avatar
     **/
     function post_author_avatar( $size = 50, $default = '', $alt = '', $args = null ) {
         $post_author_id = get_post_field( 'post_author', get_the_ID() );
         echo get_avatar($post_author_id, $size, $default, $alt, $args);
     }

    /**
    * Get the first category name
    *
    * @param string $term
    */
    function first_category($term = 'category') {
        $cats = get_the_terms(get_the_ID(), $term);
        $cat  = is_array($cats) ? $cats[0]->name : '';
        echo esc_html($cat);
    }

    /**
    * Get the first category link
    *
    * @param string $term
    */
    function first_category_link($term='category') {
        $cats = get_the_terms(get_the_ID(), $term);
        $cat  = is_array($cats) ? get_category_link($cats[0]->term_id) : '';
        echo esc_url($cat);
    }

    /**
     * Limit latter
    *
    * @param $string
    * @param $limit_length
    * @param string $suffix
     */
    function limit_latter($string, $limit_length, $suffix = '...' ) {
        if ( strlen($string) > $limit_length && !empty($limit_length) ) {
            echo strip_shortcodes(substr($string, 0, $limit_length) . $suffix);
        } else {
            echo strip_shortcodes($string);
        }
    }

    /**
    * Image from Theme Settings
    *
    * @param $settins_key
    * @param string $class
    * @param string $alt
    */
    function image_from_settings( $settings_key = '', $class = '', $alt = '' ) {
        $opt = get_option('zoomy_opt' );
        $page_image = function_exists('get_field') ? get_field($settings_key) : '';
        $sett_image = !empty($opt[$settings_key]) ? $opt[$settings_key] : '';
        $image = $page_image == '' ? $sett_image : $page_image;
        if ( !empty($image['id']) ) {
            echo wp_get_attachment_image($image['id'], 'full', '', array('class' => $class));
        }
        elseif ( !empty($image['url']) && empty($image['id']) ) {
            $class = !empty($class) ? "class='$class'" : '';
            echo "<img src='{$image['url']}' $class alt='$alt'>";
        }
    }

    function excerpt_settings( $settings_key = '' ) {
        $opt = get_option('zoomy_opt' );
        $page_image = function_exists('get_field') ? get_field($settings_key) : '';
        $sett_image = !empty($opt[$settings_key]) ? $opt[$settings_key] : '';
        $image = $page_image == '' ? $sett_image : $page_image;
        if ( !empty($image['id']) ) {
            echo wp_get_attachment_image($image['id'], 'full', '', array('class' => $class));
        }
        elseif ( !empty($image['url']) && empty($image['id']) ) {
            $class = !empty($class) ? "class='$class'" : '';
            echo "<img src='{$image['url']}' $class alt='$alt'>";
        }
    }
}

/**
 * Instance of Zoomy_Helper_Class class
 */
function Zoomy_helper() {
    return Zoomy_Helper_Class::instance();
}