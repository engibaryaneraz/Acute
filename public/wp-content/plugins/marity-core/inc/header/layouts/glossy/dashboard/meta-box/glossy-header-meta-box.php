<?php

if ( ! function_exists( 'marity_core_add_glossy_header_meta' ) ) {
	/**
	 * Function that add additional header layout meta box options
	 *
	 * @param object $page
	 */
	function marity_core_add_glossy_header_meta( $page ) {

		$section = $page->add_section_element(
			array(
				'name'       => 'qodef_glossy_header_section',
				'title'      => esc_html__( 'Glossy Header', 'marity-core' ),
				'dependency' => array(
					'show' => array(
						'qodef_header_layout' => array(
							'values'        => 'glossy',
							'default_value' => '',
						),
					),
				),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_glossy_header_height',
				'title'       => esc_html__( 'Header Height', 'marity-core' ),
				'description' => esc_html__( 'Enter header height', 'marity-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px', 'marity-core' ),
				),
			)
		);

		/*$section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_glossy_header_background_color',
				'title'       => esc_html__( 'Header Background Color', 'marity-core' ),
				'description' => esc_html__( 'Enter header background color', 'marity-core' ),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_glossy_header_border_color',
				'title'       => esc_html__( 'Header Border Color', 'marity-core' ),
				'description' => esc_html__( 'Enter header border color', 'marity-core' ),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_glossy_header_border_width',
				'title'       => esc_html__( 'Header Border Width', 'marity-core' ),
				'description' => esc_html__( 'Enter header border width size', 'marity-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px', 'marity-core' ),
				),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_glossy_header_border_style',
				'title'       => esc_html__( 'Header Border Style', 'marity-core' ),
				'description' => esc_html__( 'Choose header border style', 'marity-core' ),
				'options'     => marity_core_get_select_type_options_pool( 'border_style' ),
			)
		);*/
	}

	add_action( 'marity_core_action_after_page_header_meta_map', 'marity_core_add_glossy_header_meta' );
}
