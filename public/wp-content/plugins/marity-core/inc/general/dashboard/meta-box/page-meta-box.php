<?php

if ( ! function_exists( 'marity_core_add_general_page_meta_box' ) ) {
	/**
	 * Function that add general meta box options for this module
	 *
	 * @param object $page
	 */
	function marity_core_add_general_page_meta_box( $page ) {

		$general_tab = $page->add_tab_element(
			array(
				'name'        => 'tab-page',
				'icon'        => 'fa fa-cog',
				'title'       => esc_html__( 'Page Settings', 'marity-core' ),
				'description' => esc_html__( 'General page layout settings', 'marity-core' ),
			)
		);

        $general_tab->add_field_element(
            array(
                'field_type'  => 'text',
                'name'        => 'qodef_page_custom_css_class',
                'title'       => esc_html__( 'Page Custom CSS Class', 'marity-core' ),
                'description' => esc_html__( 'Set custom CSS Class to body tag', 'marity-core' )
            )
        );

        $general_tab->add_field_element(
            array(
                'field_type'  => 'yesno',
                'name'        => 'qodef_page_border_top',
                'title'       => esc_html__( 'Page Border Top', 'marity-core' ),
                'description' => esc_html__( 'Set top border on page content', 'marity-core' ),
                'default' => esc_html__( 'Set top border on page content', 'marity-core' ),
            )
        );

		$general_tab->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_page_background_color',
				'title'       => esc_html__( 'Page Background Color', 'marity-core' ),
				'description' => esc_html__( 'Set background color', 'marity-core' ),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'  => 'image',
				'name'        => 'qodef_page_background_image',
				'title'       => esc_html__( 'Page Background Image', 'marity-core' ),
				'description' => esc_html__( 'Set background image', 'marity-core' ),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_page_background_repeat',
				'title'       => esc_html__( 'Page Background Image Repeat', 'marity-core' ),
				'description' => esc_html__( 'Set background image repeat', 'marity-core' ),
				'options'     => array(
					''          => esc_html__( 'Default', 'marity-core' ),
					'no-repeat' => esc_html__( 'No Repeat', 'marity-core' ),
					'repeat'    => esc_html__( 'Repeat', 'marity-core' ),
					'repeat-x'  => esc_html__( 'Repeat-x', 'marity-core' ),
					'repeat-y'  => esc_html__( 'Repeat-y', 'marity-core' ),
				),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_page_background_size',
				'title'       => esc_html__( 'Page Background Image Size', 'marity-core' ),
				'description' => esc_html__( 'Set background image size', 'marity-core' ),
				'options'     => array(
					''        => esc_html__( 'Default', 'marity-core' ),
					'contain' => esc_html__( 'Contain', 'marity-core' ),
					'cover'   => esc_html__( 'Cover', 'marity-core' ),
				),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_page_background_attachment',
				'title'       => esc_html__( 'Page Background Image Attachment', 'marity-core' ),
				'description' => esc_html__( 'Set background image attachment', 'marity-core' ),
				'options'     => array(
					''       => esc_html__( 'Default', 'marity-core' ),
					'fixed'  => esc_html__( 'Fixed', 'marity-core' ),
					'scroll' => esc_html__( 'Scroll', 'marity-core' ),
				),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_page_content_padding',
				'title'       => esc_html__( 'Page Content Padding', 'marity-core' ),
				'description' => esc_html__( 'Set padding that will be applied for page content in format: top right bottom left (e.g. 10px 5px 10px 5px)', 'marity-core' ),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_page_content_padding_mobile',
				'title'       => esc_html__( 'Page Content Padding Mobile', 'marity-core' ),
				'description' => esc_html__( 'Set padding that will be applied for page content on mobile screens (1024px and below) in format: top right bottom left (e.g. 10px 5px 10px 5px)', 'marity-core' ),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'    => 'select',
				'name'          => 'qodef_boxed',
				'title'         => esc_html__( 'Boxed Layout', 'marity-core' ),
				'description'   => esc_html__( 'Set boxed layout', 'marity-core' ),
                'default_value' => 'no',
				'options'       => marity_core_get_select_type_options_pool( 'yes_no' ),
			)
		);

		$boxed_section = $general_tab->add_section_element(
			array(
				'name'       => 'qodef_boxed_section',
				'title'      => esc_html__( 'Boxed Layout Section', 'marity-core' ),
				'dependency' => array(
					'hide' => array(
						'qodef_boxed' => array(
							'values'        => 'no',
							'default_value' => '',
						),
					),
				),
			)
		);

		$boxed_section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_boxed_background_color',
				'title'       => esc_html__( 'Boxed Background Color', 'marity-core' ),
				'description' => esc_html__( 'Set boxed background color', 'marity-core' ),
			)
		);

		$boxed_section->add_field_element(
			array(
				'field_type'  => 'image',
				'name'        => 'qodef_boxed_background_pattern',
				'title'       => esc_html__( 'Boxed Background Pattern', 'marity-core' ),
				'description' => esc_html__( 'Set boxed background pattern', 'marity-core' ),
			)
		);

		$boxed_section->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_boxed_background_pattern_behavior',
				'title'       => esc_html__( 'Boxed Background Pattern Behavior', 'marity-core' ),
				'description' => esc_html__( 'Set boxed background pattern behavior', 'marity-core' ),
				'options'     => array(
					''       => esc_html__( 'Default', 'marity-core' ),
					'fixed'  => esc_html__( 'Fixed', 'marity-core' ),
					'scroll' => esc_html__( 'Scroll', 'marity-core' ),
				),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'    => 'select',
				'name'          => 'qodef_passepartout',
				'title'         => esc_html__( 'Passepartout', 'marity-core' ),
				'description'   => esc_html__( 'Enabling this option will display a passepartout around website content', 'marity-core' ),
				'default_value' => '',
				'options'       => marity_core_get_select_type_options_pool( 'yes_no' ),
			)
		);

		$passepartout_section = $general_tab->add_section_element(
			array(
				'name'       => 'qodef_passepartout_section',
				'dependency' => array(
					'hide' => array(
						'qodef_passepartout' => array(
							'values'        => 'no',
							'default_value' => '',
						),
					),
				),
			)
		);

		$passepartout_section->add_field_element(
			array(
				'field_type'  => 'color',
				'name'        => 'qodef_passepartout_color',
				'title'       => esc_html__( 'Passepartout Color', 'marity-core' ),
				'description' => esc_html__( 'Choose background color for passepartout', 'marity-core' ),
			)
		);

		$passepartout_section->add_field_element(
			array(
				'field_type'  => 'image',
				'name'        => 'qodef_passepartout_image',
				'title'       => esc_html__( 'Passepartout Background Image', 'marity-core' ),
				'description' => esc_html__( 'Set background image for passepartout', 'marity-core' ),
			)
		);

		$passepartout_section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_passepartout_size',
				'title'       => esc_html__( 'Passepartout Size', 'marity-core' ),
				'description' => esc_html__( 'Enter size amount for passepartout', 'marity-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px or %', 'marity-core' ),
				),
			)
		);

		$passepartout_section->add_field_element(
			array(
				'field_type'  => 'text',
				'name'        => 'qodef_passepartout_size_responsive',
				'title'       => esc_html__( 'Passepartout Responsive Size', 'marity-core' ),
				'description' => esc_html__( 'Enter size amount for passepartout for smaller screens (1024px and below)', 'marity-core' ),
				'args'        => array(
					'suffix' => esc_html__( 'px or %', 'marity-core' ),
				),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'  => 'select',
				'name'        => 'qodef_content_width',
				'title'       => esc_html__( 'Initial Width of Content', 'marity-core' ),
				'description' => esc_html__( 'Choose the initial width of content which is in grid (applies to pages set to "Default Template" and rows set to "In Grid")', 'marity-core' ),
				'options'     => marity_core_get_select_type_options_pool( 'content_width' ),
			)
		);

		$general_tab->add_field_element(
			array(
				'field_type'    => 'yesno',
				'default_value' => 'no',
				'name'          => 'qodef_content_behind_header',
				'title'         => esc_html__( 'Always put content behind header', 'marity-core' ),
				'description'   => esc_html__( 'Enabling this option will put page content behind page header', 'marity-core' ),
			)
		);

		// Hook to include additional options after module options
		do_action( 'marity_core_action_after_general_page_meta_box_map', $general_tab );
	}

	add_action( 'marity_core_action_after_general_meta_box_map', 'marity_core_add_general_page_meta_box', 9 );
}

if ( ! function_exists( 'marity_core_add_general_page_meta_box_callback' ) ) {
	/**
	 * Function that set current meta box callback as general callback functions
	 *
	 * @param array $callbacks
	 *
	 * @return array
	 */
	function marity_core_add_general_page_meta_box_callback( $callbacks ) {
		$callbacks['page'] = 'marity_core_add_general_page_meta_box';

		return $callbacks;
	}

	add_filter( 'marity_core_filter_general_meta_box_callbacks', 'marity_core_add_general_page_meta_box_callback' );
}
