<?php

if ( ! function_exists( 'marity_core_add_banner_variation_link_overlay' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_banner_variation_link_overlay( $variations ) {
		$variations['link-overlay'] = esc_html__( 'Link Overlay', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_banner_layouts', 'marity_core_add_banner_variation_link_overlay' );
}
