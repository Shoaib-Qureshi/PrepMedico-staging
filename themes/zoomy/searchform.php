<?php

add_filter( 'get_search_form', function ( $form ) {
	$value = get_search_query() ? get_search_query() : '';
	$form  = '<div class="blog-search-widget">
                 <form action="' . esc_url( home_url( "/" ) ) . '" class="comments-form">
                    <input type="search" name="s" placeholder="' . esc_attr__( 'Type To Search', 'zoomy' ) . '" value="' . esc_attr( $value ) . '" class="mb-20">
                    <button class="theme_btn comment_btn">' . esc_attr__( 'Search Now', 'zoomy' ) . '</button>
                    </form></div>';
	return $form;
} );