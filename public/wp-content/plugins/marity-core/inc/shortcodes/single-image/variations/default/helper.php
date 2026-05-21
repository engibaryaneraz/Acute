<?php

if ( ! function_exists( 'marity_core_add_single_image_variation_default' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_single_image_variation_default( $variations ) {
		$variations['default'] = esc_html__( 'Default', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_single_image_layouts', 'marity_core_add_single_image_variation_default' );
}
