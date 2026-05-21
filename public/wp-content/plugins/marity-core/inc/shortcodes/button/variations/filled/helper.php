<?php

if ( ! function_exists( 'marity_core_add_button_variation_filled' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_button_variation_filled( $variations ) {
		$variations['filled'] = esc_html__( 'Filled', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_button_layouts', 'marity_core_add_button_variation_filled' );
}
