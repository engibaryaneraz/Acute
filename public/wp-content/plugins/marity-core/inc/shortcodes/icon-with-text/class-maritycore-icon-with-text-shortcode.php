<?php

if ( ! function_exists( 'marity_core_add_icon_with_text_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_icon_with_text_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Icon_With_Text_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_icon_with_text_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Icon_With_Text_Shortcode extends MarityCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'marity_core_filter_icon_with_text_layouts', array() ) );

			$options_map   = marity_core_get_variations_options_map( $this->get_layouts() );
			$default_value = $options_map['default_value'];

			$this->set_extra_options( apply_filters( 'marity_core_filter_icon_with_text_extra_options', array(), $default_value ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/icon-with-text' );
			$this->set_base( 'marity_core_icon_with_text' );
			$this->set_name( esc_html__( 'Icon With Text', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds icon with text element', 'marity-core' ) );
            $this->set_scripts(
                array(
                    'MotionPathPlugin' => array(
                        'registered' => true,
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

			$options_map = marity_core_get_variations_options_map( $this->get_layouts() );

			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'layout',
					'title'         => esc_html__( 'Layout', 'marity-core' ),
					'options'       => $this->get_layouts(),
					'default_value' => $options_map['default_value'],
					'visibility'    => array( 'map_for_page_builder' => $options_map['visibility'] ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'link',
					'title'         => esc_html__( 'Link', 'marity-core' ),
					'default_value' => '',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'target',
					'title'         => esc_html__( 'Link Target', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
					'default_value' => '_self',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'icon_type',
					'title'         => esc_html__( 'Icon Type', 'marity-core' ),
					'options'       => array(
						'icon-pack'   => esc_html__( 'Icon Pack', 'marity-core' ),
						'custom-icon' => esc_html__( 'Custom Icon', 'marity-core' ),
                        'svg-icon'    => esc_html__( 'SVG Icon', 'marity-core' ),
                        'no-icon'     => esc_html__( 'No Icon', 'marity-core' ),
					),
					'default_value' => 'icon-pack',
					'group'         => esc_html__( 'Icon', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'image',
					'name'       => 'custom_icon',
					'title'      => esc_html__( 'Custom Icon', 'marity-core' ),
					'group'      => esc_html__( 'Icon', 'marity-core' ),
					'dependency' => array(
						'show' => array(
							'icon_type' => array(
								'values'        => 'custom-icon',
								'default_value' => 'icon-pack',
							),
						),
					),
				)
			);
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'svg',
                    'title'      => esc_html__( 'SVG Icon', 'marity-core' ),
                    'group'      => esc_html__( 'Icon', 'marity-core' ),
                    'dependency' => array(
                        'show' => array(
                            'icon_type' => array(
                                'values'        => 'svg-icon',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'svg_size',
                    'title'       => esc_html__( 'SVG Size', 'marity-core' ),
                    'group'       => esc_html__( 'SVG Icon Style', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'icon_type' => array(
                                'values'        => 'svg-icon',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'svg_margin',
                    'title'      => esc_html__( 'Svg Margin', 'marity-core' ),
                    'description' => esc_html__( 'Set margin that will be applied in format: top right bottom left (e.g. 10px 5px 10px 5px)', 'marity-core' ),
                    'group'       => esc_html__( 'SVG Icon Style', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'icon_type' => array(
                                'values'        => 'svg-icon',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'color',
                    'name'        => 'svg_color',
                    'title'       => esc_html__( 'Icon Color', 'marity-core' ),
                    'description' => esc_html__( 'In order for color to work, you need to set inline style fill or stroke to currentColor for all svg elements on which you want to allow color change.', 'marity-core' ),
                    'group'       => esc_html__( 'SVG Icon Style', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'icon_type' => array(
                                'values'        => 'svg-icon',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'icon_gradient_background',
                    'title'         => esc_html__( 'Icon Gradient Background', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'group'       => esc_html__( 'SVG Icon Style', 'marity-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'retina_scaling',
					'title'         => esc_html__( 'Enable Retina Scaling', 'marity-core' ),
					'description'   => esc_html__( 'Image uploaded should be two times the height.', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
					'default_value' => 'no',
					'group'         => esc_html__( 'Icon', 'marity-core' ),
					'dependency'    => array(
						'show' => array(
							'icon_type' => array(
								'values'        => 'custom-icon',
								'default_value' => 'icon-pack',
							),
						),
					),
				)
			);
			$this->import_shortcode_options(
				array(
					'shortcode_base'    => 'marity_core_icon',
					'exclude'           => array( 'custom_class', 'link', 'target', 'margin' ),
					'additional_params' => array(
						'nested_group' => esc_html__( 'Icon', 'marity-core' ),
						'dependency'   => array(
							'show' => array(
								'icon_type' => array(
									'values'        => 'icon-pack',
									'default_value' => 'icon-pack',
								),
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
					'field_type' => 'text',
					'name'       => 'title_margin_top',
					'title'      => esc_html__( 'Title Margin Top', 'marity-core' ),
					'group'      => esc_html__( 'Title Style', 'marity-core' ),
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
                    'field_type'    => 'text',
                    'name'          => 'button_text',
                    'title'         => esc_html__( 'Button Text', 'marity-core' ),
                    'default_value' => '',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'button_link',
                    'title'         => esc_html__( 'Button Link', 'marity-core' ),
                    'default_value' => '',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'button_target',
                    'title'         => esc_html__( 'Button Link Target', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
                    'default_value' => '_self',
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'button_alignment',
                    'title'      => esc_html__( 'Button Alignment', 'marity-core' ),
                    'options'    => array(
                        ''       => esc_html__( 'Default', 'marity-core' ),
                        'left'   => esc_html__( 'Left', 'marity-core' ),
                        'center' => esc_html__( 'Center', 'marity-core' ),
                        'right'  => esc_html__( 'Right', 'marity-core' ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'button_margin_top',
                    'title'      => esc_html__( 'Button Margin Top', 'marity-core' ),
                    'group'      => esc_html__( 'Button Style', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'enable_link_holder',
                    'title'         => esc_html__( 'Enable Link Holder', 'marity-core' ),
                    'description'   => esc_html__( 'Enable this option will set link clickable over all content', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'yes_no' ),
                    'default_value' => 'yes',
                    'dependency' => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => 'top',
                            ),
                        ),
                    ),
                )
            );
			$this->map_extra_options();
		}

        public function load_assets() {
            wp_enqueue_script( 'MotionPathPlugin' );
        }

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
            $atts['svg_styles']     = $this->get_svg_styles( $atts );
			$atts['image_styles']   = $this->get_image_styles( $atts );
			$atts['title_styles']   = $this->get_title_styles( $atts );
			$atts['text_styles']    = $this->get_text_styles( $atts );
            $atts['button_styles']  = $this->get_button_styles( $atts );
			$atts['icon_params']    = $this->generate_icon_params( $atts );

			return marity_core_get_template_part( 'shortcodes/icon-with-text', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-icon-with-text';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['icon_gradient_background'] ) ? 'qodef-icon-gradient-bg--' . $atts['icon_gradient_background'] : '';
			$holder_classes[] = ! empty( $atts['icon_type'] ) ? 'qodef--' . $atts['icon_type'] : '';
			$holder_classes[] = ( 'yes' === $atts['retina_scaling'] ) ? 'qodef--retina' : '';
            $holder_classes[] = ( 'yes' === $atts['enable_link_holder'] ) ? 'qodef--enable-link-holder' : '';
            $holder_classes[] = ! empty( $atts['button_alignment'] ) ? 'qodef-button-alignment--' . $atts['button_alignment'] : 'qodef-button-alignment--center';

			$holder_classes = apply_filters( 'marity_core_filter_icon_with_text_variation_classes', $holder_classes, $atts );

			return implode( ' ', $holder_classes );
		}

		private function get_image_styles( $atts ) {
			$styles = array();

			if ( 'yes' === $atts['retina_scaling'] && ! empty( $atts['custom_icon'] ) ) {
				$image_meta = wp_get_attachment_metadata( $atts['custom_icon'] );

				if ( ! empty( $image_meta['width'] ) ) {
					$styles[] = 'width: ' . round( $image_meta['width'] / 2 ) . 'px';
				}
			}

            if ( ! empty( $atts['svg_margin'] ) && '' !== $atts['svg_margin'] ) {
                $styles[] = 'margin: ' . $atts['svg_margin'];
            }

			return $styles;
		}

        private function get_svg_styles( $atts ) {
            $styles = array();

            if ( '' !== $atts['svg_size'] ) {
                if ( qode_framework_string_ends_with_space_units( $atts['svg_size'] ) ) {
                    $styles[] = 'width: ' . $atts['svg_size'];
                } else {
                    $styles[] = 'width: ' . intval( $atts['svg_size'] ) . 'px';
                }
            }

            if ( ! empty( $atts['svg_color'] ) ) {
                $styles[] = 'color: ' . $atts['svg_color'];
            }

            return $styles;
        }

		private function get_title_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['title_margin_top'] ) {
				if ( qode_framework_string_ends_with_space_units( $atts['title_margin_top'] ) ) {
					$styles[] = 'margin-top: ' . $atts['title_margin_top'];
				} else {
					$styles[] = 'margin-top: ' . intval( $atts['title_margin_top'] ) . 'px';
				}
			}

			if ( ! empty( $atts['title_color'] ) ) {
				$styles[] = 'color: ' . $atts['title_color'];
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

        private function get_button_styles( $atts ) {
            $styles = array();

            if ( '' !== $atts['button_margin_top'] ) {
                if ( qode_framework_string_ends_with_space_units( $atts['button_margin_top'] ) ) {
                    $styles[] = 'margin-top: ' . $atts['button_margin_top'];
                } else {
                    $styles[] = 'margin-top: ' . intval( $atts['button_margin_top'] ) . 'px';
                }
            }

            return $styles;
        }

		private function generate_icon_params( $atts ) {
			$params = $this->populate_imported_shortcode_atts(
				array(
					'shortcode_base' => 'marity_core_icon',
					'exclude'        => array( 'custom_class', 'link', 'target', 'margin' ),
					'atts'           => $atts,
				)
			);

			return $params;
		}
	}
}
