<?php

if ( ! function_exists( 'marity_core_add_custom_font_variation_simple' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_custom_font_variation_simple( $variations ) {
		$variations['simple'] = esc_html__( 'Simple', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_custom_font_layouts', 'marity_core_add_custom_font_variation_simple' );
}
