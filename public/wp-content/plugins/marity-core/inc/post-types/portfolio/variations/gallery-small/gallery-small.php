<?php

if ( ! function_exists( 'marity_core_add_portfolio_single_variation_gallery_small' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_portfolio_single_variation_gallery_small( $variations ) {
		$variations['gallery-small'] = esc_html__( 'Gallery - Small', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_single_layout_options', 'marity_core_add_portfolio_single_variation_gallery_small' );
}
