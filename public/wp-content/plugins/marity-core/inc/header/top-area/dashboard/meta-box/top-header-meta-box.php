<?php
if ( ! function_exists( 'marity_core_add_top_area_meta_options' ) ) {
	/**
	 * Function that add additional header layout meta box options
	 *
	 * @param object $page
	 */
	function marity_core_add_top_area_meta_options( $page ) {
		$top_area_section = $page->add_section_element(
			array(
				'name'       => 'qodef_top_area_section',
				'title'      => esc_html__( 'Top Area', 'marity-core' ),
				'dependency' => array(
					'hide' => array(
						'qodef_header_layout' => array(
							'values'        => marity_core_dependency_for_top_area_options(),
							'default_value' => '',
						),
					),
				),
			)
		);

		$top_area_section->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_top_area_header',
				'title'       => esc_html__( 'Top Area', 'marity-core' ),
				'description' => esc_html__( 'Enable top area', 'marity-core' ),
				'options'     => marity_core_get_select_type_options_pool( 'yes_no' ),
			)
		);

		$top_area_options_section = $top_area_section->add_section_element(
			array(
				'name'        => 'qodef_top_area_options_section',
				'title'       => esc_html__( 'Top Area Options', 'marity-core' ),
				'description' => esc_html__( 'Set desired values for top area', 'marity-core' ),
				'dependency'  => array(
					'show' => array(
						'qodef_top_area_header' => array(
							'values'        => 'yes',
							'default_value' => 'no',
						),
					),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'    => 'select',
				'name'          => 'qodef_top_area_header_in_grid',
				'title'         => esc_html__( 'Content in Grid', 'marity-core' ),
				'description'   => esc_html__( 'Set content to be in grid', 'marity-core' ),
				'options'       => marity_core_get_select_type_options_pool( 'no_yes' ),
				'default_value' => '',
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_top_area_header_height',
				'title'       => esc_html__( 'Top Area Height', 'marity-core' ),
				'description' => esc_html__( 'Enter top area height (default is 30px)', 'marity-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px', 'marity-core' ),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type' => 'text',
				'name'       => 'qodef_top_area_header_side_padding',
				'title'      => esc_html__( 'Top Area Side Padding', 'marity-core' ),
				'args'       => array(
					'suffix' => esc_html__( 'px or %', 'marity-core' ),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_set_top_area_header_content_alignment',
				'title'       => esc_html__( 'Content Alignment', 'marity-core' ),
				'description' => esc_html__( 'Set widgets content alignment inside top header area', 'marity-core' ),
				'options'     => array(
					''       => esc_html__( 'Default', 'marity-core' ),
					'center' => esc_html__( 'Center', 'marity-core' ),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_top_area_header_background_color',
				'title'       => esc_html__( 'Top Area Background Color', 'marity-core' ),
				'description' => esc_html__( 'Choose top area background color', 'marity-core' ),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_top_area_header_border_color',
				'title'       => esc_html__( 'Top Area Border Color', 'marity-core' ),
				'description' => esc_html__( 'Enter top area border color', 'marity-core' ),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_top_area_header_border_width',
				'title'       => esc_html__( 'Top Area Border Width', 'marity-core' ),
				'description' => esc_html__( 'Enter top area border width size', 'marity-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px', 'marity-core' ),
				),
			)
		);

		$top_area_options_section->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_top_area_header_border_style',
				'title'       => esc_html__( 'Top Area Border Style', 'marity-core' ),
				'description' => esc_html__( 'Choose top area border style', 'marity-core' ),
				'options'     => marity_core_get_select_type_options_pool( 'border_style' ),
			)
		);

		$custom_sidebars = marity_core_get_custom_sidebars();
		if ( ! empty( $custom_sidebars ) && count( $custom_sidebars ) > 1 ) {
			$top_area_options_section->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_top_area_header_custom_widget_area_left',
					'title'       => esc_html__( 'Choose Custom Left Widget Area for Top Area Header', 'marity-core' ),
					'description' => esc_html__( 'Choose custom widget area to display in top area header inside left widget area', 'marity-core' ),
					'options'     => $custom_sidebars,
				)
			);

			$top_area_options_section->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_top_area_header_custom_widget_area_right',
					'title'       => esc_html__( 'Choose Custom Right Widget Area for Top Area Header', 'marity-core' ),
					'description' => esc_html__( 'Choose custom widget area to display in top area header inside right widget area', 'marity-core' ),
					'options'     => $custom_sidebars,
				)
			);
		}
	}

	add_action( 'marity_core_action_after_page_header_meta_map', 'marity_core_add_top_area_meta_options', 20 );
}
