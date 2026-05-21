<?php

if ( ! function_exists( 'marity_core_add_magnifier_glass_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_magnifier_glass_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_MagnifierGlass_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_magnifier_glass_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_MagnifierGlass_Shortcode extends MarityCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/magnifier-glass' );
			$this->set_base( 'marity_core_magnifier_glass' );
			$this->set_name( esc_html__( 'Magnifier Glass', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays magnifier glass with provided parameters', 'marity-core' ) );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'marity-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'  => 'image',
                    'name'        => 'stage_image',
                    'title'       => esc_html__( 'Stage Image', 'marity-core' ),
                    'description' => esc_html__( 'Provide very large image eg.blurred (suggested dimensions 1920x2500px )', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'image',
                    'name'        => 'lens_image',
                    'title'       => esc_html__( 'Lens Image', 'marity-core' ),
                    'description' => esc_html__( 'Provide very large image in same dimensions as stage image', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'textarea',
                    'name'          => 'top_title',
                    'title'         => esc_html__( 'Title', 'marity-core' ),
                    'default_value' => esc_html__( 'Contrary to popular belief, Lorem Ipsum is not simply random text.', 'marity-core' ),
                    'group'         => esc_html__( 'Top Content', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'line_break_positions',
                    'title'       => esc_html__( 'Positions of Line Break', 'marity-core' ),
                    'description' => esc_html__( 'Enter the positions of the words after which you would like to create a line break. Separate the positions with commas (e.g. if you would like the first, third, and fourth word to have a line break, you would enter "1,3,4")', 'marity-core' ),
                    'group'       => esc_html__( 'Top Content', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'disable_title_break_words',
                    'title'         => esc_html__( 'Disable Title Line Break', 'marity-core' ),
                    'description'   => esc_html__( 'Enabling this option will disable title text line breaks for screen size 1024 and lower', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'group'         => esc_html__( 'Top Content', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'highlight_position',
                    'title'       => esc_html__( 'Highlight Title Position', 'marity-core' ),
                    'description' => esc_html__( 'Enter the positions of the words you would like to display as "highlight" text. Separate start and end positions with commas (e.g. if you would like to wrap from fifth to ninth words, you would enter "5,9") or if you want to highlight whole text fill -1', 'marity-core' ),
                    'group'       => esc_html__( 'Top Content', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'highlight_blur',
                    'title'         => esc_html__( 'Highlight Blur', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Top Content', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'remove_blur_on_init',
                    'title'         => esc_html__( 'Remove Blur On Init', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'group'         => esc_html__( 'Top Content', 'marity-core' ),
                    'dependency'    => array(
                        'hide' => array(
                            'highlight_blur' => array(
                                'values'        => 'no',
                                'default_value' => 'yes',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'highlight_color',
                    'title'      => esc_html__( 'Highlight Title Color', 'marity-core' ),
                    'group'      => esc_html__( 'Top Content', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'highlight_background_color',
                    'title'      => esc_html__( 'Highlight Title Background Color', 'marity-core' ),
                    'group'      => esc_html__( 'Top Content', 'marity-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'textarea',
					'name'          => 'text',
					'title'         => esc_html__( 'Text', 'marity-core' ),
					'default_value' => esc_html__( 'Contrary to popular belief, Lorem Ipsum is not simply random text.', 'marity-core' ),
                    'group'         => esc_html__( 'Top Content', 'marity-core' ),
				)
			);



            $this->set_option(
                array(
                    'field_type'    => 'textarea',
                    'name'          => 'bottom_title',
                    'title'         => esc_html__( 'Title', 'marity-core' ),
                    'default_value' => esc_html__( 'Contrary to popular belief, Lorem Ipsum is not simply random text.', 'marity-core' ),
                    'group'         => esc_html__( 'Bottom Content', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'bottom_button_text',
                    'title'         => esc_html__( 'Button Text', 'marity-core' ),
                    'default_value' => '',
                    'group'         => esc_html__( 'Bottom Content', 'marity-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'bottom_button_link',
					'title'         => esc_html__( 'Button Link', 'marity-core' ),
					'default_value' => '',
                    'group'         => esc_html__( 'Bottom Content', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'bottom_button_target',
					'title'         => esc_html__( 'Button Link Target', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
					'default_value' => '_self',
                    'group'         => esc_html__( 'Bottom Content', 'marity-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'textarea',
                    'name'          => 'bottom_text',
                    'title'         => esc_html__( 'Text', 'marity-core' ),
                    'default_value' => esc_html__( 'Contrary to popular belief, Lorem Ipsum is not simply random text.', 'marity-core' ),
                    'group'         => esc_html__( 'Bottom Content', 'marity-core' ),
                )
            );
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
			$atts['top_title']      = $this->get_modified_title( $atts );

			return marity_core_get_template_part( 'shortcodes/magnifier-glass', 'templates/magnifier-glass', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-magnifier-glass';
			$holder_classes[] = 'yes' === $atts['disable_title_break_words'] ? 'qodef-title-top-break--disabled' : '';
			$holder_classes[] = 'yes' === $atts['highlight_blur'] ? 'qodef-highlight-blur--yes' : '';
			$holder_classes[] = 'yes' === $atts['remove_blur_on_init'] ? 'qodef-remove-blur-on-init--yes' : '';

			return implode( ' ', $holder_classes );
		}

		private function get_modified_title( $atts ) {
			$text            = $atts['top_title'];
            $highlight_blur  = $atts['highlight_blur'];
            $highlight_class = 'qodef-highlight-text';

			if ( ! empty( $text ) && ! empty( $atts['highlight_position'] ) ) {

                if ( ! empty( $highlight_blur ) && 'yes' === $highlight_blur ) {
                    $highlight_class .= ' qodef-blur';
                }

				$highlight_styles   = $this->get_magnifier_glass_styles( $atts );
				$highlight_position = $atts['highlight_position'];
				$text_prefix        = '<span class="' . $highlight_class . '" ' . qode_framework_get_inline_style( $highlight_styles ) . '>';
				$text_suffix        = '</span>';
				$text_break         = '<br>';

				if ( '-1' === $highlight_position ) {

					if ( ! empty( $atts['line_break_positions'] ) ) {
						$split_title          = explode( ' ', $text );
						$line_break_positions = explode( ',', str_replace( ' ', '', $atts['line_break_positions'] ) );

						foreach ( $line_break_positions as $position ) {
							$position = intval( $position );
							if ( isset( $split_title[ $position - 1 ] ) && ! empty( $split_title[ $position - 1 ] ) ) {
								$split_title[ $position - 1 ] = $split_title[ $position - 1 ] . $text_break;
							}
						}

						$text = implode( ' ', $split_title );
					}

					$text = $text_prefix . $text . $text_suffix;
				} else {
					$split_text           = explode( ' ', $text );
					$highlight_position   = explode( ',', str_replace( ' ', '', $atts['highlight_position'] ) );
					$line_break_positions = explode( ',', str_replace( ' ', '', $atts['line_break_positions'] ) );
					$positions            = array_filter(
						array(
							'start' => isset( $highlight_position[0] ) ? $highlight_position[0] : '',
							'end'   => isset( $highlight_position[1] ) ? $highlight_position[1] : '',
						)
					);
					$positions            = array_merge( $positions, $line_break_positions );
					asort( $positions );

					if ( ! empty( $positions ) ) {
						foreach ( $positions as $key => $value ) {
							$text_prefix_html = 'start' === $key ? $text_prefix : '';
							$text_suffix_html = 'end' === $key ? $text_suffix : '';
							$text_break_html  = in_array( $value, $line_break_positions, true ) && 'start' !== $key && 'end' !== $key ? $text_break : '';

							if ( isset( $split_text[ intval( $value ) - 1 ] ) && ! empty( $split_text[ intval( $value ) - 1 ] ) ) {
								$split_text[ $value - 1 ] = $text_prefix_html . $split_text[ $value - 1 ] . $text_suffix_html . $text_break_html;
							}
						}

						$text = implode( ' ', $split_text );
					}
				}
			} else {
				$text_break = '<br>';
				if ( ! empty( $atts['line_break_positions'] ) ) {
					$split_title          = explode( ' ', $text );
					$line_break_positions = explode( ',', str_replace( ' ', '', $atts['line_break_positions'] ) );

					foreach ( $line_break_positions as $position ) {
						$position = intval( $position );
						if ( isset( $split_title[ $position - 1 ] ) && ! empty( $split_title[ $position - 1 ] ) ) {
							$split_title[ $position - 1 ] = $split_title[ $position - 1 ] . $text_break;
						}
					}

					$text = implode( ' ', $split_title );
				}
			}

			return $text;
		}

		private function get_magnifier_glass_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['highlight_color'] ) ) {
				$styles[] = 'color: ' . $atts['highlight_color'];
			}

			if ( ! empty( $atts['highlight_background_color'] ) ) {
				$styles[] = 'background-color: ' . $atts['highlight_background_color'];
			}

			return $styles;
		}
	}
}
