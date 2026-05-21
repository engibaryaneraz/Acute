<?php

if ( ! function_exists( 'marity_core_add_portfolio_list_variation_info_right' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_portfolio_list_variation_info_right( $variations ) {
		$variations['info-right'] = esc_html__( 'Info Right', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_list_layouts', 'marity_core_add_portfolio_list_variation_info_right' );
}
