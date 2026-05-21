<?php

if ( ! function_exists( 'marity_core_add_icon_with_text_variation_before_title' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_icon_with_text_variation_before_title( $variations ) {
		$variations['before-title'] = esc_html__( 'Before Title', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_icon_with_text_layouts', 'marity_core_add_icon_with_text_variation_before_title' );
}
