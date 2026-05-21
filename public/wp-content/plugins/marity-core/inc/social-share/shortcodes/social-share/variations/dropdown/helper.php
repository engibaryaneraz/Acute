<?php

if ( ! function_exists( 'marity_core_add_social_share_variation_dropdown' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_social_share_variation_dropdown( $variations ) {
		$variations['dropdown'] = esc_html__( 'Dropdown', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_social_share_layouts', 'marity_core_add_social_share_variation_dropdown' );
	add_filter( 'marity_core_filter_social_share_layout_options', 'marity_core_add_social_share_variation_dropdown' );
}
