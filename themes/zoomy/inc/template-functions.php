<?php
/**
 * Custom functions that act independently of the theme templates
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package zoomy
 */

add_image_size( 'zoomy_400x244', 400, 244, true );
add_image_size( 'zoomy_420x320', 420, 320, true );
add_image_size( 'zoomy_840x640', 840, 640, true );

// Get comment count text
function zoomy_comment_count( $post_id ) {
	$comments_number = get_comments_number( $post_id );
	if ( $comments_number == 0 ) {
		$comment_text = esc_html__( 'No Comment', 'zoomy' );
	} elseif ( $comments_number == 1 ) {
		$comment_text = esc_html__( ' Comment', 'zoomy' ) . ' (' . $comments_number . ')';
	} elseif ( $comments_number > 1 ) {
		$comment_text = esc_html__( ' Comments', 'zoomy' ) . ' (' . $comments_number . ')';
	}
	echo esc_html( $comment_text );
}

/**
 * Get a specific html tag from content
 * @return a specific HTML tag from the loaded content
 */
function zoomy_get_html_tag( $tag = 'blockquote', $content = '' ) {
	$dom = new DOMDocument();
	$dom->loadHTML( $content );
	$divs = $dom->getElementsByTagName( $tag );
	$i    = 0;
	foreach ( $divs as $div ) {
		if ( $i == 1 ) {
			break;
		}
		echo "<h4 class='c_head'>{$div->nodeValue}</h4>";
		++ $i;
	}
}

/**
 * Zoomy post breadcrumbs
 */
function zoomy_breadcrumbs() {
	$title    = get_the_title();
	if ( defined( 'LP_COURSE_CPT' ) ) {
		$posttype = learn_press_is_course_archive() || learn_press_is_course()  ? __('Course', 'zoomy') : get_post_type();
	}else{
		$posttype = get_post_type();
    }
	?>
    <ul class="breadcrumb">
        <li>
            <a class="breadcrumb-item-home" href="<?php echo esc_url( home_url( '/' ) ) ?>">
                <?php echo esc_html__('Home', 'zoomy'); ?>
            </a>
        </li>
        <li>
            <a href="javascript:void()"> <?php echo ucwords( $posttype ); ?> </a>
        </li>

		<?php
		if ( is_home() ) : ?>
        <li>
            <?php esc_html_e( 'Blog', 'zoomy' ); ?>
        </li>
		<?php endif;

		if ( is_single() && ! is_singular('lp_course') ) : ?>
        <li>
            <?php echo esc_html( $title ) ?>
        </li>
		<?php endif;

		if ( is_search() ) : ?>
        <li>
            <?php echo esc_html__( 'Search results for "', 'zoomy' );
            echo get_search_query() . '"'; ?>
        </li>
		<?php endif;

		if ( is_singular('lp_course') ) : ?>
        <li>
            <?php the_title(); ?>
        </li>
		<?php endif;

		if ( is_page() ) : ?>
        <li>
            <?php the_title(); ?>
        </li>
		<?php endif; ?>
    </ul>
	<?php
}

/**
 * Estimated reading time
 **/
function reading_time() {
	$content = get_post_field( 'post_content', get_the_ID() );
	$word_count = str_word_count( strip_tags( $content ) );
	$readingtime = ceil($word_count / 200);
	if ($readingtime == 1) {
		$timer = esc_html__( " Min", 'zoomy' );
	} else {
		$timer = esc_html__( " Min", 'zoomy' );
	}
	$totalreadingtime = $readingtime . $timer;
	echo esc_html($totalreadingtime);
}

/**
 * Course [ CATEGORY ]
 **/

function course_cageory_by_id($post_id = null, $single = true) {
	$terms = get_the_terms($post_id, 'course_category');
	$cat = '';
	$cat_with_link = '';

	if (is_array($terms)) :

		foreach ($terms as $tkey => $term) :

			$cat .= $term->slug . ' ';

			$cat_with_link .= sprintf("<a href='%s'>%s</a>", get_category_link($term->term_id), $term->name);

			if ($single) {
				break;
			}

			if ($tkey == 1) {
				break;
			}

		endforeach;

	endif;
	return $cat_with_link;
}

/**
 * Course [ RELATED POST BY TAGS ]
 **/

function zoomy_related_posts_by_tags($post_id = '', $related_count = 4, $feature_image = true) {

	try {
		if ($post_id == '') {
			$post_id = get_the_ID();
		}
		$tags  =  get_the_terms(get_the_id(), 'course_tag');

		if (!$tags) {
			return [];
		}

		$term_tags = wp_list_pluck($tags, 'term_id');

		$args = array(
			'post_type' => 'lp_course',
			'post__not_in' => array($post_id),
			'posts_per_page' => $related_count,
			'ignore_sticky_posts' => 1,
			'tax_query' => array(
				array(
					'taxonomy' => 'course_tag',
					'terms' => $term_tags,
					'field' => 'id',
					'operator' => 'IN'
				)
			),
		);
		if ($feature_image) {
			$args["meta_query"] = array(
				array(
					'key' => '_thumbnail_id',
					'compare' => 'EXISTS'
				),
			);
		}

		return get_posts($args);
	} catch (Exception $e) {

		return [];
	}
}


function zoomy_get_page_title( $page_title_name = '' ) {

    $args = array(
        'post_type'      => 'page',
        'posts_per_page' => - 1,
        'post_status'    => 'publish'
    );

    $pages = get_posts( $args );

    if ( ! empty( $pages ) ) {

        $title_name_id = '';
        foreach ( $pages as $page ) {
            if ( $page->post_title == $page_title_name ) {
                $title_name_id = $page->ID;
            }
        }
        return $title_name_id;

    }

}