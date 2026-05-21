<?php

if ( ! function_exists( 'marity_core_add_social_share_variation_list' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_social_share_variation_list( $variations ) {
		$variations['list'] = esc_html__( 'List', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_social_share_layouts', 'marity_core_add_social_share_variation_list' );
	add_filter( 'marity_core_filter_social_share_layout_options', 'marity_core_add_social_share_variation_list' );
}

if ( ! function_exists( 'marity_core_set_default_social_share_variation_list' ) ) {
	/**
	 * Function that set default variation layout for this module
	 *
	 * @return string
	 */
	function marity_core_set_default_social_share_variation_list() {
		return 'list';
	}

	add_filter( 'marity_core_filter_social_share_layout_default_value', 'marity_core_set_default_social_share_variation_list' );
}
