<?php

if ( ! function_exists( 'marity_core_add_process_info_tabs_variation_indent_slider' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_process_info_tabs_variation_indent_slider( $variations ) {
		$variations['indent-slider'] = esc_html__( 'Indent Slider', 'marity-core' );

		return $variations;
	}

	//add_filter( 'marity_core_filter_process_info_tabs_layouts', 'marity_core_add_process_info_tabs_variation_indent_slider' );
}
