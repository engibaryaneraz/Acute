<?php

if ( ! function_exists( 'marity_core_add_blog_list_variation_minimal' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_blog_list_variation_minimal( $variations ) {
		$variations['minimal'] = esc_html__( 'Minimal', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_blog_list_layouts', 'marity_core_add_blog_list_variation_minimal' );
	add_filter( 'marity_core_filter_simple_blog_list_widget_layouts', 'marity_core_add_blog_list_variation_minimal' );
}
