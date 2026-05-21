<?php

if ( ! function_exists( 'marity_core_add_portfolio_single_variation_masonry_small' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_portfolio_single_variation_masonry_small( $variations ) {
		$variations['masonry-small'] = esc_html__( 'Masonry - Small', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_single_layout_options', 'marity_core_add_portfolio_single_variation_masonry_small' );
}

if ( ! function_exists( 'marity_core_include_masonry_for_portfolio_single_variation_masonry_small' ) ) {
	/**
	 * Function that include masonry scripts for current module layout
	 *
	 * @param string $post_type
	 *
	 * @return string
	 */
	function marity_core_include_masonry_for_portfolio_single_variation_masonry_small( $post_type ) {
		$portfolio_template = marity_core_get_post_value_through_levels( 'qodef_portfolio_single_layout' );

		if ( 'masonry-small' === $portfolio_template ) {
			$post_type = 'portfolio-item';
		}

		return $post_type;
	}

	add_filter( 'marity_filter_allowed_post_type_to_enqueue_masonry_scripts', 'marity_core_include_masonry_for_portfolio_single_variation_masonry_small' );
}
