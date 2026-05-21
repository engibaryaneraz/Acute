<?php

if ( ! function_exists( 'marity_core_add_button_variation_outlined' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_button_variation_outlined( $variations ) {
		$variations['outlined'] = esc_html__( 'Outlined', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_button_layouts', 'marity_core_add_button_variation_outlined' );
}
