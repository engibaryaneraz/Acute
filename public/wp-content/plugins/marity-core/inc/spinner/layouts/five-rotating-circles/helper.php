<?php

if ( ! function_exists( 'marity_core_add_five_rotating_circles_spinner_layout_option' ) ) {
	/**
	 * Function that set new value into page spinner layout options map
	 *
	 * @param array $layouts - module layouts
	 *
	 * @return array
	 */
	function marity_core_add_five_rotating_circles_spinner_layout_option( $layouts ) {
		$layouts['five-rotating-circles'] = esc_html__( '5 Rotating Circles', 'marity-core' );

		return $layouts;
	}

	add_filter( 'marity_core_filter_page_spinner_layout_options', 'marity_core_add_five_rotating_circles_spinner_layout_option' );
}
