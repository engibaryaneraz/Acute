<?php

if ( ! function_exists( 'marity_core_add_interactive_link_showcase_variation_interactive_list' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_interactive_link_showcase_variation_interactive_list( $variations ) {
		$variations['interactive-list'] = esc_html__( 'Interactive List', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_interactive_link_showcase_layouts', 'marity_core_add_interactive_link_showcase_variation_interactive_list' );
}
