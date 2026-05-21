<?php

if ( ! function_exists( 'marity_core_filter_portfolio_list_info_right_overlay' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_filter_portfolio_list_info_right_overlay( $variations ) {
		$variations['overlay'] = esc_html__( 'Overlay', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_list_info_right_animation_options', 'marity_core_filter_portfolio_list_info_right_overlay' );
}
