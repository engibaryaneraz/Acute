<?php

if ( ! function_exists( 'marity_core_add_standard_header_options' ) ) {
	/**
	 * Function that add additional header layout options
	 *
	 * @param object $page
	 * @param array $general_header_tab
	 */
	function marity_core_add_standard_header_options( $page, $general_header_tab ) {

		$section = $general_header_tab->add_section_element(
			array(
				'name'        => 'qodef_standard_header_section',
				'title'       => esc_html__( 'Standard Header', 'marity-core' ),
				'description' => esc_html__( 'Standard header settings', 'marity-core' ),
				'dependency'  => array(
					'show' => array(
						'qodef_header_layout' => array(
							'values'        => 'standard',
							'default_value' => '',
						),
					),
				),
			)
		);

        $section->add_field_element(
            array(
                'field_type'    => 'select',
                'name'          => 'qodef_standard_header_glossy',
                'title'         => esc_html__( 'Header Glossy', 'marity-core' ),
                'description'   => esc_html__( 'Choose a predefined header style for header elements', 'marity-core' ),
                'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                'default_value' => 'no',
            )
        );

		$section->add_field_element(
			array(
				'field_type'    => 'yesno',
				'name'          => 'qodef_standard_header_in_grid',
				'title'         => esc_html__( 'Content in Grid', 'marity-core' ),
				'description'   => esc_html__( 'Set content to be in grid', 'marity-core' ),
				'default_value' => 'no',
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_standard_header_height',
				'title'       => esc_html__( 'Header Height', 'marity-core' ),
				'description' => esc_html__( 'Enter header height', 'marity-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px', 'marity-core' ),
				),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_standard_header_side_padding',
				'title'       => esc_html__( 'Header Side Padding', 'marity-core' ),
				'description' => esc_html__( 'Enter side padding for header area', 'marity-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px or %', 'marity-core' ),
				),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_standard_header_background_color',
				'title'       => esc_html__( 'Header Background Color', 'marity-core' ),
				'description' => esc_html__( 'Enter header background color', 'marity-core' ),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_standard_header_border_color',
				'title'       => esc_html__( 'Header Border Color', 'marity-core' ),
				'description' => esc_html__( 'Enter header border color', 'marity-core' ),
			)
		);

		$section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_standard_header_border_width',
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
				'name'        => 'qodef_standard_header_border_style',
				'title'       => esc_html__( 'Header Border Style', 'marity-core' ),
				'description' => esc_html__( 'Choose header border style', 'marity-core' ),
				'options'     => marity_core_get_select_type_options_pool( 'border_style' ),
			)
		);

		$section->add_field_element(
			array(
				'field_type'    => 'select',
				'name'          => 'qodef_standard_header_menu_position',
				'title'         => esc_html__( 'Menu position', 'marity-core' ),
				'default_value' => 'right',
				'options'       => array(
					'left'   => esc_html__( 'Left', 'marity-core' ),
					'center' => esc_html__( 'Center', 'marity-core' ),
					'right'  => esc_html__( 'Right', 'marity-core' ),
				),
			)
		);
	}

	add_action( 'marity_core_action_after_header_options_map', 'marity_core_add_standard_header_options', 10, 2 );
}
