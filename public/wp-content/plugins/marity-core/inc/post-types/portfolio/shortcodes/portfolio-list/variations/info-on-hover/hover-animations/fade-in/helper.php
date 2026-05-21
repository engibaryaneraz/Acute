<?php

if ( ! function_exists( 'marity_core_filter_portfolio_list_info_on_hover_fade_in' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_filter_portfolio_list_info_on_hover_fade_in( $variations ) {
		$variations['fade-in'] = esc_html__( 'Fade In', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_list_info_on_hover_animation_options', 'marity_core_filter_portfolio_list_info_on_hover_fade_in' );
}
