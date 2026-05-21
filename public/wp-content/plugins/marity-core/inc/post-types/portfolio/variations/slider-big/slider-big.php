<?php

if ( ! function_exists( 'marity_core_add_portfolio_single_variation_slider_big' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_portfolio_single_variation_slider_big( $variations ) {
		$variations['slider-big'] = esc_html__( 'Slider - Big', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_single_layout_options', 'marity_core_add_portfolio_single_variation_slider_big' );
}
