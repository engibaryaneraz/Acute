<?php

if ( ! function_exists( 'marity_core_add_fonts_options' ) ) {
	/**
	 * Function that add options for this module
	 */
	function marity_core_add_fonts_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope'       => MARITY_CORE_OPTIONS_NAME,
				'type'        => 'admin',
				'slug'        => 'fonts',
				'title'       => esc_html__( 'Fonts', 'marity-core' ),
				'description' => esc_html__( 'Global Fonts Options', 'marity-core' ),
				'icon'        => 'fa fa-cog',
			)
		);

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_enable_google_fonts',
					'title'         => esc_html__( 'Enable Google Fonts', 'marity-core' ),
					'default_value' => 'yes',
					'args'          => array(
						'custom_class' => 'qodef-enable-google-fonts',
					),
				)
			);

			$google_fonts_section = $page->add_section_element(
				array(
					'name'       => 'qodef_google_fonts_section',
					'title'      => esc_html__( 'Google Fonts Options', 'marity-core' ),
					'dependency' => array(
						'show' => array(
							'qodef_enable_google_fonts' => array(
								'values'        => 'yes',
								'default_value' => '',
							),
						),
					),
				)
			);

			$page_repeater = $google_fonts_section->add_repeater_element(
				array(
					'name'        => 'qodef_choose_google_fonts',
					'title'       => esc_html__( 'Google Fonts to Include', 'marity-core' ),
					'description' => esc_html__( 'Choose Google Fonts which you want to use on your website', 'marity-core' ),
					'button_text' => esc_html__( 'Add New Google Font', 'marity-core' ),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type'  => 'googlefont',
					'name'        => 'qodef_choose_google_font',
					'title'       => esc_html__( 'Google Font', 'marity-core' ),
					'description' => esc_html__( 'Choose Google Font', 'marity-core' ),
					'args'        => array(
						'include' => 'google-fonts',
					),
				)
			);

			$google_fonts_section->add_field_element(
				array(
					'field_type'  => 'checkbox',
					'name'        => 'qodef_google_fonts_weight',
					'title'       => esc_html__( 'Google Fonts Weight', 'marity-core' ),
					'description' => esc_html__( 'Choose a default Google Fonts weights for your website. Impact on page load time', 'marity-core' ),
					'options'     => array(
						'100'  => esc_html__( '100 Thin', 'marity-core' ),
						'100i' => esc_html__( '100 Thin Italic', 'marity-core' ),
						'200'  => esc_html__( '200 Extra-Light', 'marity-core' ),
						'200i' => esc_html__( '200 Extra-Light Italic', 'marity-core' ),
						'300'  => esc_html__( '300 Light', 'marity-core' ),
						'300i' => esc_html__( '300 Light Italic', 'marity-core' ),
						'400'  => esc_html__( '400 Regular', 'marity-core' ),
						'400i' => esc_html__( '400 Regular Italic', 'marity-core' ),
						'500'  => esc_html__( '500 Medium', 'marity-core' ),
						'500i' => esc_html__( '500 Medium Italic', 'marity-core' ),
						'600'  => esc_html__( '600 Semi-Bold', 'marity-core' ),
						'600i' => esc_html__( '600 Semi-Bold Italic', 'marity-core' ),
						'700'  => esc_html__( '700 Bold', 'marity-core' ),
						'700i' => esc_html__( '700 Bold Italic', 'marity-core' ),
						'800'  => esc_html__( '800 Extra-Bold', 'marity-core' ),
						'800i' => esc_html__( '800 Extra-Bold Italic', 'marity-core' ),
						'900'  => esc_html__( '900 Ultra-Bold', 'marity-core' ),
						'900i' => esc_html__( '900 Ultra-Bold Italic', 'marity-core' ),
					),
				)
			);

			$google_fonts_section->add_field_element(
				array(
					'field_type'  => 'checkbox',
					'name'        => 'qodef_google_fonts_subset',
					'title'       => esc_html__( 'Google Fonts Style', 'marity-core' ),
					'description' => esc_html__( 'Choose a default Google Fonts style for your website. Impact on page load time', 'marity-core' ),
					'options'     => array(
						'latin'        => esc_html__( 'Latin', 'marity-core' ),
						'latin-ext'    => esc_html__( 'Latin Extended', 'marity-core' ),
						'cyrillic'     => esc_html__( 'Cyrillic', 'marity-core' ),
						'cyrillic-ext' => esc_html__( 'Cyrillic Extended', 'marity-core' ),
						'greek'        => esc_html__( 'Greek', 'marity-core' ),
						'greek-ext'    => esc_html__( 'Greek Extended', 'marity-core' ),
						'vietnamese'   => esc_html__( 'Vietnamese', 'marity-core' ),
					),
				)
			);

			$page_repeater = $page->add_repeater_element(
				array(
					'name'        => 'qodef_custom_fonts',
					'title'       => esc_html__( 'Custom Fonts', 'marity-core' ),
					'description' => esc_html__( 'Add custom fonts', 'marity-core' ),
					'button_text' => esc_html__( 'Add New Custom Font', 'marity-core' ),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'file',
					'name'       => 'qodef_custom_font_ttf',
					'title'      => esc_html__( 'Custom Font TTF', 'marity-core' ),
					'args'       => array(
						'allowed_type' => 'application/octet-stream',
					),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'file',
					'name'       => 'qodef_custom_font_otf',
					'title'      => esc_html__( 'Custom Font OTF', 'marity-core' ),
					'args'       => array(
						'allowed_type' => 'application/octet-stream',
					),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'file',
					'name'       => 'qodef_custom_font_woff',
					'title'      => esc_html__( 'Custom Font WOFF', 'marity-core' ),
					'args'       => array(
						'allowed_type' => 'application/octet-stream',
					),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'file',
					'name'       => 'qodef_custom_font_woff2',
					'title'      => esc_html__( 'Custom Font WOFF2', 'marity-core' ),
					'args'       => array(
						'allowed_type' => 'application/octet-stream',
					),
				)
			);

			$page_repeater->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_custom_font_name',
					'title'      => esc_html__( 'Custom Font Name', 'marity-core' ),
				)
			);

			// Hook to include additional options after module options
			do_action( 'marity_core_action_after_page_fonts_options_map', $page );
		}
	}

	add_action( 'marity_core_action_default_options_init', 'marity_core_add_fonts_options', marity_core_get_admin_options_map_position( 'fonts' ) );
}
