<?php

if ( ! function_exists( 'marity_core_add_image_with_text_variation_text_below' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_image_with_text_variation_text_below( $variations ) {
		$variations['text-below'] = esc_html__( 'Text Below', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_image_with_text_layouts', 'marity_core_add_image_with_text_variation_text_below' );
}
