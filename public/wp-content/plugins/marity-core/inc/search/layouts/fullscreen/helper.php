<?php

if ( ! function_exists( 'marity_core_register_fullscreen_search_layout' ) ) {
	/**
	 * Function that add variation layout into global list
	 *
	 * @param array $search_layouts
	 *
	 * @return array
	 */
	function marity_core_register_fullscreen_search_layout( $search_layouts ) {
		$search_layouts['fullscreen'] = 'MarityCore_Fullscreen_Search';

		return $search_layouts;
	}

	add_filter( 'marity_core_filter_register_search_layouts', 'marity_core_register_fullscreen_search_layout' );
}
