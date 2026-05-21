<?php

if ( ! function_exists( 'marity_core_add_info_location_variation_background_text' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_info_location_variation_background_text( $variations ) {
		$variations['background-text'] = esc_html__( 'Background Text', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_info_location_layouts', 'marity_core_add_info_location_variation_background_text' );
}
