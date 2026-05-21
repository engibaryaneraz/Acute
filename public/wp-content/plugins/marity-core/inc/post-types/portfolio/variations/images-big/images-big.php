<?php

if ( ! function_exists( 'marity_core_add_portfolio_single_variation_images_big' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_portfolio_single_variation_images_big( $variations ) {
		$variations['images-big'] = esc_html__( 'Images - Big', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_single_layout_options', 'marity_core_add_portfolio_single_variation_images_big' );
}

if ( ! function_exists( 'marity_core_set_default_portfolio_single_variation_compact' ) ) {
	/**
	 * Function that set default variation layout for current module
	 *
	 * @return string
	 */
	function marity_core_set_default_portfolio_single_variation_compact() {
		return 'images-big';
	}

	add_filter( 'marity_core_filter_portfolio_single_layout_default_value', 'marity_core_set_default_portfolio_single_variation_compact' );
}
