<?php

if ( ! function_exists( 'marity_core_add_interactive_link_showcase_variation_list' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_interactive_link_showcase_variation_list( $variations ) {
		$variations['list'] = esc_html__( 'List', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_interactive_link_showcase_layouts', 'marity_core_add_interactive_link_showcase_variation_list' );
}
