<?php

if ( ! function_exists( 'marity_core_add_blog_list_variation_simple' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_add_blog_list_variation_simple( $variations ) {
		$variations['simple'] = esc_html__( 'Simple', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_blog_list_layouts', 'marity_core_add_blog_list_variation_simple' );
}

if ( ! function_exists( 'marity_core_set_blog_list_variation_simple_as_default_layout' ) ) {
	/**
	 * Function that set variation default layout value for this module
	 *
	 * @param string $default_value
	 * @param string $shortcode_base
	 *
	 * @return string
	 */
	function marity_core_set_blog_list_variation_simple_as_default_layout( $default_value, $shortcode_base ) {

		if ( 'marity_core_blog_list' === $shortcode_base ) {
			$default_value = 'simple';
		}

		return $default_value;
	}

	add_filter( 'marity_core_filter_map_layout_options_default_value', 'marity_core_set_blog_list_variation_simple_as_default_layout', 10, 2 );
}

if ( ! function_exists( 'marity_core_load_blog_list_variation_simple_assets' ) ) {
	/**
	 * Function that return is global blog asses allowed for variation layout
	 *
	 * @param bool $is_enabled
	 * @param array $params
	 *
	 * @return bool
	 */
	function marity_core_load_blog_list_variation_simple_assets( $is_enabled, $params ) {

		if ( 'simple' === $params['layout'] ) {
			$is_enabled = true;
		}

		return $is_enabled;
	}

	add_filter( 'marity_core_filter_load_blog_list_assets', 'marity_core_load_blog_list_variation_simple_assets', 10, 2 );
}

if ( ! function_exists( 'marity_core_register_blog_list_simple_scripts' ) ) {
	/**
	 * Function that register modules 3rd party scripts
	 *
	 * @param array $scripts
	 *
	 * @return array
	 */
	function marity_core_register_blog_list_simple_scripts( $scripts ) {

		$scripts['wp-mediaelement']    = array(
			'registered' => true,
		);
		$scripts['mediaelement-vimeo'] = array(
			'registered' => true,
		);

		return $scripts;
	}

	add_filter( 'marity_core_filter_blog_list_register_scripts', 'marity_core_register_blog_list_simple_scripts' );
}

if ( ! function_exists( 'marity_core_register_blog_list_simple_styles' ) ) {
	/**
	 * Function that register modules 3rd party scripts
	 *
	 * @param array $styles
	 *
	 * @return array
	 */
	function marity_core_register_blog_list_simple_styles( $styles ) {

		$styles['wp-mediaelement'] = array(
			'registered' => true,
		);

		return $styles;
	}

	add_filter( 'marity_core_filter_blog_list_register_styles', 'marity_core_register_blog_list_simple_styles' );
}
