<?php

if ( ! function_exists( 'marity_core_add_progress_bar_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_progress_bar_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Progress_Bar_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_progress_bar_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Progress_Bar_Shortcode extends MarityCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/progress-bar' );
			$this->set_base( 'marity_core_progress_bar' );
			$this->set_name( esc_html__( 'Progress Bar', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays progress bar with provided parameters', 'marity-core' ) );
			$this->set_scripts(
				array(
					'progress-bar-line'   => array(
						'registered' => false,
						'url'        => MARITY_CORE_INC_URL_PATH . '/shortcodes/progress-bar/assets/js/plugins/jquery.lineProgressbar.js',
						'dependency' => array( 'jquery' ),
					),
					'progress-bar-circle' => array(
						'registered' => false,
						'url'        => MARITY_CORE_INC_URL_PATH . '/shortcodes/progress-bar/assets/js/plugins/progressbar.min.js',
						'dependency' => array( 'jquery' ),
					),
				)
			);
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
					'name'          => 'layout',
					'title'         => esc_html__( 'Layout', 'marity-core' ),
					'options'       => array(
						'circle'      => esc_html__( 'Circle', 'marity-core' ),
						'semi-circle' => esc_html__( 'Semi Circle', 'marity-core' ),
						'line'        => esc_html__( 'Line', 'marity-core' ),
						'custom'      => esc_html__( 'Custom', 'marity-core' ),
					),
					'default_value' => 'line',
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'appearance',
                    'title'         => esc_html__( 'Appearance', 'marity-core' ),
                    'options'       => array(
                        ''       => esc_html__( 'Default', 'marity-core' ),
                        'glossy' => esc_html__( 'Glossy', 'marity-core' ),
                    ),
                    'default_value' => '',
                    'dependency' => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => 'line',
                                'default_value' => 'circle',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'background_color',
                    'title'      => esc_html__( 'Background Color', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => 'line',
                                'default_value' => 'circle',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Box Style', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'border_color',
                    'title'      => esc_html__( 'Border Color', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => 'line',
                                'default_value' => 'circle',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Box Style', 'marity-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'textarea_html',
					'name'       => 'custom_shape',
					'title'      => esc_html__( 'Custom Shape (SVG code)', 'marity-core' ),
					'dependency' => array(
						'show' => array(
							'layout' => array(
								'values'        => 'custom',
								'default_value' => '_self',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'select',
					'name'       => 'percentage_type',
					'title'      => esc_html__( 'Percentage Type', 'marity-core' ),
					'options'    => array(
						''         => esc_html__( 'Default', 'marity-core' ),
						'floating' => esc_html__( 'Floating', 'marity-core' ),
                        'hidden'   => esc_html__( 'Hidden', 'marity-core' ),
					),
					'dependency' => array(
						'show' => array(
							'layout' => array(
								'values'        => 'line',
								'default_value' => 'circle',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'active_line_color',
					'title'      => esc_html__( 'Active Line Color', 'marity-core' ),
					'group'      => esc_html__( 'Line Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'active_line_width',
					'title'       => esc_html__( 'Active Line Width', 'marity-core' ),
					'description' => esc_html__( 'Enter width for active line without unit. Default value is 4 (1 is equal 3.59px for circle and custom type)', 'marity-core' ),
					'group'       => esc_html__( 'Line Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'inactive_line_color',
					'title'      => esc_html__( 'Inactive Color', 'marity-core' ),
					'group'      => esc_html__( 'Line Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'inactive_line_width',
					'title'       => esc_html__( 'Inactive Line Width', 'marity-core' ),
					'description' => esc_html__( 'Enter width for inactive line without unit. Default value is 4 (1 is equal 3.59px for circle and custom type)', 'marity-core' ),
					'group'       => esc_html__( 'Line Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'duration',
					'title'       => esc_html__( 'Animation Duration (ms)', 'marity-core' ),
					'description' => esc_html__( 'Speed of progress animation in milliseconds. Default value is 1600.', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'number',
					'title'         => esc_html__( 'Percentage Number', 'marity-core' ),
					'description'   => esc_html__( 'Enter percentage number for progress bar', 'marity-core' ),
					'default_value' => '46',
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'number_color',
					'title'      => esc_html__( 'Number Color', 'marity-core' ),
					'group'      => esc_html__( 'Number Style', 'marity-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'show_number_decoration',
                    'title'         => esc_html__( 'Show Number Decoration', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'dependency' => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => 'line',
                                'default_value' => 'circle',
                            ),
                        ),
                    ),
                    'group'         => esc_html__( 'Number Style', 'marity-core' ),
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
                            'percentage_type' => array(
                                'values'        => 'hidden',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'supertitle_tag',
                    'title'         => esc_html__( 'Supertitle Tag', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'title_tag' ),
                    'default_value' => 'h2',
                    'group'         => esc_html__( 'Supertitle Style', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'supertitle_color',
                    'title'      => esc_html__( 'Supertitle Color', 'marity-core' ),
                    'group'      => esc_html__( 'Supertitle Style', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'supertitle_margin',
                    'title'       => esc_html__( 'Supertitle Margin', 'marity-core' ),
                    'description'   => esc_html__( 'Insert margin for supertitle (10px 5px 10px 5px)', 'marity-core' ),
                    'group'       => esc_html__( 'Supertitle Style', 'marity-core' ),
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
					'field_type'    => 'select',
					'name'          => 'title_tag',
					'title'         => esc_html__( 'Title Tag', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'title_tag' ),
					'default_value' => 'h5',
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
					'field_type'  => 'text',
					'name'        => 'title_margin',
					'title'       => esc_html__( 'Title Margin', 'marity-core' ),
					'group'       => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
		}

		public function load_assets() {
			$atts = $this->get_atts();

			if ( 'line' === $atts['layout'] ) {
				wp_enqueue_script( 'progress-bar-line' );
			} else {
				wp_enqueue_script( 'progress-bar-circle' );
			}
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'marity_core_progress_bar', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']    = $this->get_holder_classes( $atts );
			$atts['title_styles']      = $this->get_title_styles( $atts );
			$atts['supertitle_styles'] = $this->get_supertitle_styles( $atts );
            $atts['box_styles']        = $this->get_box_styles( $atts );
			$atts['data_attrs']        = $this->get_data_attrs( $atts );

			return marity_core_get_template_part( 'shortcodes/progress-bar', 'templates/progress-bar', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-progress-bar';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['appearance'] ) ? 'qodef-appearance--' . $atts['appearance'] : '';
			$holder_classes[] = ! empty( $atts['show_number_decoration'] ) ? 'qodef-number-decoration--' . $atts['show_number_decoration'] : '';

			if ( 'line' === $atts['layout'] && ! empty( $atts['percentage_type'] ) ) {
				$holder_classes[] = 'qodef-percentage--' . $atts['percentage_type'];
			}

			return implode( ' ', $holder_classes );
		}

		private function get_data_attrs( $atts ) {
			$data = array();

			if ( ! empty( $atts['layout'] ) ) {
				$data['data-layout'] = $atts['layout'];
			}

			$data['data-active-line-color'] = ! empty( $atts['active_line_color'] ) ? $atts['active_line_color'] : '#000';
			$data['data-active-line-width'] = ! empty( $atts['active_line_width'] ) ? floatval( $atts['active_line_width'] ) : 1;

			$data['data-inactive-line-color'] = ! empty( $atts['inactive_line_color'] ) ? $atts['inactive_line_color'] : '#dbdcdc';
			$data['data-inactive-line-width'] = ! empty( $atts['inactive_line_width'] ) ? floatval( $atts['inactive_line_width'] ) : 1;

			$data['data-duration'] = ! empty( $atts['duration'] ) ? intval( $atts['duration'] ) : '';
			$data['data-number']   = ! empty( $atts['number'] ) ? $atts['number'] : '0.00';

			$data['data-text-color'] = ! empty( $atts['number_color'] ) ? $atts['number_color'] : '#000';

			return $data;
		}

		private function get_title_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['title_margin'] ) {
                $styles[] = 'margin-top: ' . intval( $atts['title_margin'] ) . 'px';
			}

			if ( ! empty( $atts['title_color'] ) ) {
				$styles[] = 'color: ' . $atts['title_color'];
			}

			return $styles;
		}

        private function get_supertitle_styles( $atts ) {
            $styles = array();

            if ( '' !== $atts['supertitle_margin'] ) {
                $styles[] = 'margin: ' .  $atts['supertitle_margin'] ;
            }

            if ( ! empty( $atts['supertitle_color'] ) ) {
                $styles[] = 'color: ' . $atts['supertitle_color'];
            }

            return $styles;
        }

        private function get_box_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['appearance'] && 'glossy' === $atts['appearance'] ) ) {

                if ( ! empty( $atts['background_color'] ) ) {
                    $styles[] = 'background-color: ' . $atts['background_color'];
                }

                if ( ! empty( $atts['border_color'] ) ) {
                    $styles[] = 'border-color: ' . $atts['border_color'];
                }
            }

            return $styles;
        }
	}
}
