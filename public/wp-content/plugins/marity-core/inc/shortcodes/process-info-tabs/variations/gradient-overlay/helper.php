<?php

if ( ! function_exists( 'marity_core_add_process_info_tabs_variation_gradient_overlay' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_process_info_tabs_variation_gradient_overlay( $variations ) {
		$variations['gradient-overlay'] = esc_html__( 'Gradient Overlay', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_process_info_tabs_layouts', 'marity_core_add_process_info_tabs_variation_gradient_overlay' );
}
