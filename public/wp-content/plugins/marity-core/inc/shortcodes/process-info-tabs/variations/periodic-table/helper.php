<?php

if ( ! function_exists( 'marity_core_add_process_info_tabs_variation_periodic_table' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_process_info_tabs_variation_periodic_table( $variations ) {
		$variations['periodic-table'] = esc_html__( 'Periodic Table', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_process_info_tabs_layouts', 'marity_core_add_process_info_tabs_variation_periodic_table' );
}
