<?php

if ( ! function_exists( 'marity_core_add_pricing_table_variation_standard' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_pricing_table_variation_standard( $variations ) {

		$variations['standard'] = esc_html__( 'Standard', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_pricing_table_layouts', 'marity_core_add_pricing_table_variation_standard' );
}
