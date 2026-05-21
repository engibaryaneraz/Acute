<?php

if ( ! function_exists( 'marity_core_add_blog_list_variation_side_by_side' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_blog_list_variation_side_by_side( $variations ) {
		$variations['side-by-side'] = esc_html__( 'Side By Side', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_blog_list_layouts', 'marity_core_add_blog_list_variation_side_by_side' );
	add_filter( 'marity_core_filter_simple_blog_list_widget_layouts', 'marity_core_add_blog_list_variation_side_by_side' );
}
