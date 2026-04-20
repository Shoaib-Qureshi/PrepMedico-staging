<?php

/**
 * Prevent loading this file directly
 */
defined( 'ABSPATH' ) || exit();

wp_enqueue_style( 'nice-select' );
wp_enqueue_script( 'nice-select' );

$obj_id = get_queried_object_id();

$paged     = get_query_var( 'paged' ) ? intval( get_query_var( 'paged' ) ) : 1;
$tax_query = '';

if ( is_tax( 'course_category' ) ) {
	$tax_query = array(
		array(
			'taxonomy' => 'course_category',
			'field'    => 'term_id',
			'terms'    => $obj_id,
		)
	);
}

$args = array(
	'post_type'      => LP_COURSE_CPT,
	'orderby'        => 'modified',
	'order'          => $_GET['orderBy'] ?? 'DESC',
	'posts_per_page' => LP()->settings->get( 'learn_press_archive_course_limit' ),
	'paged'          => $paged,
	'tax_query'      => $tax_query,
);

$query = new WP_Query( $args );

$total = $query->found_posts;
if ( $total     == 0 ) {
	$message    = '<p class="message message-error">' . esc_html__( 'No courses found!', 'zoomy' ) . '</p>';
	$index      = esc_html__( 'There are no available courses!', 'zoomy' );
} elseif ( $total == 1 ) {
	$index      = esc_html__( 'Showing only one result', 'zoomy' );
} else {
	$courses_per_page = absint( LP()->settings->get( 'archive_course_limit' ) );
	$from       = 1 + ( $paged - 1 ) * $courses_per_page;
	$to         = ( $paged * $courses_per_page > $total ) ? $total : $paged * $courses_per_page;

	if ( $from  == $to ) {
		$index  = sprintf(
			esc_html__( 'Showing last course of %s results', 'zoomy' ),
			$total
		);
	} else {
		$index  = sprintf(
			esc_html__( 'Showing %s-%s of %s results', 'zoomy' ),
			$from,
			$to,
			$total
		);
	}
}
?>

<div class="archive-course-filter mt-60 mb-40">
    <div class="row">
        <div class="col-md-6">
            <p class="text-index-result"> <?php echo esc_html( $index ); ?> </p>
        </div>
        <div class="col-md-6 d-inline-flex justify-content-end z-text-sm-center">
			<?php
			get_template_part( 'learnpress/filter-category-dropdown' );
			get_template_part( 'learnpress/filter', 'order' );
			?>
        </div>
    </div>
</div>

<div class="course-archive-wrapper">
	<?php
	if ( $query->have_posts() ) : ?>
        <div class="row">
			<?php
			while ( $query->have_posts() ) : $query->the_post();
				get_template_part( 'learnpress/content-course', 'archive' );
			endwhile; ?>
            <div class="pagination-area col-lg-12 content-align-center text-center mt-40 mb-60">
				<?php
				$big = 999999999; // need an unlikely integer
				echo paginate_links( array(
					'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
					'format'    => '?paged=%#%',
					'current'   => max( 1, get_query_var( 'paged' ) ),
					'total'     => $query->max_num_pages,
					'prev_text' => '<i class="fas fa-chevron-left"></i>',
					'next_text' => '<i class="fas fa-chevron-right"></i>'
				) );
				?>
            </div>
        </div>
	<?php endif;
	wp_reset_postdata();
	?>
</div>