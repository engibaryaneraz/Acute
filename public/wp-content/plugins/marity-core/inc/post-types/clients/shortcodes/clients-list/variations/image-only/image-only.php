<?php

if ( ! function_exists( 'marity_core_add_clients_list_variation_image_only' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_clients_list_variation_image_only( $variations ) {
		$variations['image-only'] = esc_html__( 'Image Only', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_clients_list_layouts', 'marity_core_add_clients_list_variation_image_only' );
}
