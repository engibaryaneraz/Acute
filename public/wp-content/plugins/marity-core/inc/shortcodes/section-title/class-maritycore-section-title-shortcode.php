<?php

if ( ! function_exists( 'marity_core_add_section_title_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_section_title_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Section_Title_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_section_title_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Section_Title_Shortcode extends MarityCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/section-title' );
			$this->set_base( 'marity_core_section_title' );
			$this->set_name( esc_html__( 'Section Title', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds section title element', 'marity-core' ) );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'marity-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'show_supertitle',
                    'title'         => esc_html__( 'Show Supertitle', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'supertitle',
                    'title'         => esc_html__( 'Supertitle', 'marity-core' ),
                    'default_value' => esc_html__( 'Supertitle Text', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'show_supertitle' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'supertitle_color',
                    'title'      => esc_html__( 'Supertitle Color', 'marity-core' ),
                    'group'      => esc_html__( 'Supertitle Style', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'show_supertitle' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'supertitle_margin_bottom',
                    'title'      => esc_html__( 'Supertitle Margin Bottom', 'marity-core' ),
                    'group'      => esc_html__( 'Supertitle Style', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'show_supertitle' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'supertitle_line_color',
                    'title'      => esc_html__( 'Supertitle Line Color', 'marity-core' ),
                    'group'      => esc_html__( 'Supertitle Style', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'show_supertitle' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'title',
					'title'         => esc_html__( 'Title', 'marity-core' ),
					'default_value' => esc_html__( 'Title Text', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'line_break_positions',
					'title'       => esc_html__( 'Positions of Line Break', 'marity-core' ),
					'description' => esc_html__( 'Enter the positions of the words after which you would like to create a line break. Separate the positions with commas (e.g. if you would like the first, third, and fourth word to have a line break, you would enter "1,3,4")', 'marity-core' ),
					'group'       => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'disable_title_break_words',
					'title'         => esc_html__( 'Disable Title Line Break', 'marity-core' ),
					'description'   => esc_html__( 'Enabling this option will disable title line breaks for screen size 1024 and lower', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
					'default_value' => 'no',
					'group'         => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'title_tag',
					'title'         => esc_html__( 'Title Tag', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'title_tag' ),
					'default_value' => 'h2',
					'group'         => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'title_color',
					'title'      => esc_html__( 'Title Color', 'marity-core' ),
					'group'      => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'title_font_size',
                    'title'      => esc_html__( 'Title Font Size', 'marity-core' ),
                    'group'      => esc_html__( 'Title Style', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'title_tag' => array(
                                'values'        => 'p',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'title_font_weight',
                    'title'      => esc_html__( 'Title Font Weight', 'marity-core' ),
                    'group'      => esc_html__( 'Title Style', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'title_tag' => array(
                                'values'        => 'p',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'title_line_height',
                    'title'      => esc_html__( 'Title Line Height', 'marity-core' ),
                    'group'      => esc_html__( 'Title Style', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'title_tag' => array(
                                'values'        => 'p',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'link',
					'title'      => esc_html__( 'Title Custom Link', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'target',
					'title'         => esc_html__( 'Custom Link Target', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
					'default_value' => '_self',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'textarea',
					'name'          => 'text',
					'title'         => esc_html__( 'Text', 'marity-core' ),
					'default_value' => esc_html__( 'Contrary to popular belief, Lorem Ipsum is not simply random text.', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'text_color',
					'title'      => esc_html__( 'Text Color', 'marity-core' ),
					'group'      => esc_html__( 'Text Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'text_margin_top',
					'title'      => esc_html__( 'Text Margin Top', 'marity-core' ),
					'group'      => esc_html__( 'Text Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'select',
					'name'       => 'content_alignment',
					'title'      => esc_html__( 'Content Alignment', 'marity-core' ),
					'options'    => array(
						''       => esc_html__( 'Default', 'marity-core' ),
						'left'   => esc_html__( 'Left', 'marity-core' ),
						'center' => esc_html__( 'Center', 'marity-core' ),
						'right'  => esc_html__( 'Right', 'marity-core' ),
					),
				)
			);

            $this->import_shortcode_options(
                array(
                    'shortcode_base'    => 'marity_core_button',
                    'exclude'           => array( 'custom_class' ),
                    'additional_params' => array(
                        'nested_group' => esc_html__( 'Button', 'marity-core' ),
                    ),
                )
            );
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']         = $this->get_holder_classes( $atts );
			$atts['title']                  = $this->get_modified_title( $atts );
            $atts['supertitle_styles']      = $this->get_supertitle_styles( $atts );
            $atts['supertitle_line_styles'] = $this->get_supertitle_line_styles( $atts );
			$atts['title_styles']           = $this->get_title_styles( $atts );
			$atts['text_styles']            = $this->get_text_styles( $atts );
            $atts['button_params']          = $this->generate_button_params( $atts );

			return marity_core_get_template_part( 'shortcodes/section-title', 'templates/section-title', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-section-title';
            $holder_classes[] = ! empty( $atts['show_supertitle'] ) ? 'qodef-show_supertitle--' . $atts['show_supertitle'] : '';
			$holder_classes[] = ! empty( $atts['content_alignment'] ) ? 'qodef-alignment--' . $atts['content_alignment'] : 'qodef-alignment--left';
			$holder_classes[] = 'yes' === $atts['disable_title_break_words'] ? 'qodef-title-break--disabled' : '';

			return implode( ' ', $holder_classes );
		}

		private function get_modified_title( $atts ) {
			$title = $atts['title'];

			if ( ! empty( $title ) && ! empty( $atts['line_break_positions'] ) ) {
				$split_title          = explode( ' ', $title );
				$line_break_positions = explode( ',', str_replace( ' ', '', $atts['line_break_positions'] ) );

				foreach ( $line_break_positions as $position ) {
					$position = intval( $position );
					if ( isset( $split_title[ $position - 1 ] ) && ! empty( $split_title[ $position - 1 ] ) ) {
						$split_title[ $position - 1 ] = $split_title[ $position - 1 ] . '<br />';
					}
				}

				$title = implode( ' ', $split_title );
			}

			return $title;
		}

        private function get_supertitle_styles( $atts ) {
            $styles = array();

            if ( '' !== $atts['supertitle_margin_bottom'] ) {
                if ( qode_framework_string_ends_with_space_units( $atts['supertitle_margin_bottom'] ) ) {
                    $styles[] = 'margin-bottom: ' . $atts['supertitle_margin_bottom'];
                } else {
                    $styles[] = 'margin-bottom: ' . intval( $atts['supertitle_margin_bottom'] ) . 'px';
                }
            }

            if ( ! empty( $atts['supertitle_color'] ) ) {
                $styles[] = 'color: ' . $atts['supertitle_color'];
            }

            return $styles;
        }

        private function get_supertitle_line_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['supertitle_line_color'] ) ) {
                $styles[] = 'background-color: ' . $atts['supertitle_line_color'];
            }

            return $styles;
        }

		private function get_title_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['title_color'] ) ) {
				$styles[] = 'color: ' . $atts['title_color'];
			}

            if ( ! empty( $atts['title_font_size'] ) ) {
                $styles[] = 'font-size: ' . $atts['title_font_size'];
            }

            if ( ! empty( $atts['title_font_weight'] ) ) {
                $styles[] = 'font-weight: ' . $atts['title_font_weight'];
            }

            if ( ! empty( $atts['title_line_height'] ) ) {
                $styles[] = 'line-height: ' . $atts['title_line_height'];
            }

			return $styles;
		}

		private function get_text_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['text_margin_top'] ) {
				if ( qode_framework_string_ends_with_space_units( $atts['text_margin_top'] ) ) {
					$styles[] = 'margin-top: ' . $atts['text_margin_top'];
				} else {
					$styles[] = 'margin-top: ' . intval( $atts['text_margin_top'] ) . 'px';
				}
			}

			if ( ! empty( $atts['text_color'] ) ) {
				$styles[] = 'color: ' . $atts['text_color'];
			}

			return $styles;
		}

        private function generate_button_params( $atts ) {
            $params = $this->populate_imported_shortcode_atts(
                array(
                    'shortcode_base' => 'marity_core_button',
                    'exclude'        => array( 'custom_class' ),
                    'atts'           => $atts,
                )
            );

            return $params;
        }
	}
}
