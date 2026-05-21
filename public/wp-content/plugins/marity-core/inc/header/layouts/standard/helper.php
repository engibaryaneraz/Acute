<?php

if ( ! function_exists( 'marity_core_add_standard_header_global_option' ) ) {
	/**
	 * This function set header type value for global header option map
	 */
	function marity_core_add_standard_header_global_option( $header_layout_options ) {
		$header_layout_options['standard'] = array(
			'image' => MARITY_CORE_HEADER_LAYOUTS_URL_PATH . '/standard/assets/img/standard-header.png',
			'label' => esc_html__( 'Standard', 'marity-core' ),
		);

		return $header_layout_options;
	}

	add_filter( 'marity_core_filter_header_layout_option', 'marity_core_add_standard_header_global_option' );
}

if ( ! function_exists( 'marity_core_set_standard_header_as_default_global_option' ) ) {
	/**
	 * This function set header type as default option value for global header option map
	 */
	function marity_core_set_standard_header_as_default_global_option() {
		return 'standard';
	}

	add_filter( 'marity_core_filter_header_layout_default_option_value', 'marity_core_set_standard_header_as_default_global_option' );
}

if ( ! function_exists( 'marity_core_register_standard_header_layout' ) ) {
	/**
	 * Function which add header layout into global list
	 *
	 * @param array $header_layouts
	 *
	 * @return array
	 */
	function marity_core_register_standard_header_layout( $header_layouts ) {
		$header_layouts['standard'] = 'MarityCore_Standard_Header';

		return $header_layouts;
	}

	add_filter( 'marity_core_filter_register_header_layouts', 'marity_core_register_standard_header_layout' );
}
