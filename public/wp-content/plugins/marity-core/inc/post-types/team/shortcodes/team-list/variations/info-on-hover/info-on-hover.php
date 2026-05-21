<?php

if ( ! function_exists( 'marity_core_add_team_list_variation_info_on_hover' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_team_list_variation_info_on_hover( $variations ) {
		$variations['info-on-hover'] = esc_html__( 'Info on Hover', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_team_list_layouts', 'marity_core_add_team_list_variation_info_on_hover' );
}
