<?php

if ( ! function_exists( 'marity_core_add_portfolio_list_variation_info_on_image' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_portfolio_list_variation_info_on_image( $variations ) {
		$variations['info-on-image'] = esc_html__( 'Info On Image', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_list_layouts', 'marity_core_add_portfolio_list_variation_info_on_image' );
}
