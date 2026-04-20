<?php

$default_order = apply_filters( 'lp_default_order_course_option', array(
	'none'          => esc_html__( 'Select Order', 'zoomy' ),
	'ASC'           => esc_html__( 'Sort by: Ascending', 'zoomy' ),
	'DESC'          => esc_html__( 'Sort by: Descending', 'zoomy' ),
	'date'          => esc_html__( 'Sort by: Date', 'zoomy' ),
	'comment_count' => esc_html__( 'Sort by: Popularity', 'zoomy' )
) );

$obj_id = get_queried_object_id();
if ( is_category() ) {
	$current_url = get_term_link( $obj_id );
} else {
	$current_url = get_permalink( $obj_id );
}
?>

<div class="lp-course-order ms-3">
    <select name="orderby" onChange="window.document.location.href=this.options[this.selectedIndex].value;">
		<?php
		$selected = isset( $_REQUEST['orderBy'] ) ? $_REQUEST['orderBy'] : '';
		foreach ( $default_order as $selected_key => $order ) {
			$order_url = add_query_arg( 'orderBy', esc_attr( $selected_key ), '' );
			if ( $selected == $selected_key ) {
				echo '<option selected value="' . $order_url . '">' . ( $order ) . '</option>';
			} else {
				echo '<option  value="' . $order_url . '">' . ( $order ) . '</option>';
			}
		}
		?>
    </select>
</div>