<?php

if ( ! function_exists( 'marity_core_add_icon_list_item_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_icon_list_item_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Icon_List_Item_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_icon_list_item_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Icon_List_Item_Shortcode extends MarityCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/icon-list-item' );
			$this->set_base( 'marity_core_icon_list_item' );
			$this->set_name( esc_html__( 'Icon List Item', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds icon list item element', 'marity-core' ) );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'item_margin_bottom',
					'title'      => esc_html__( 'Item Margin Bottom', 'marity-core' ),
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
			$this->import_shortcode_options(
				array(
					'shortcode_base'    => 'marity_core_icon',
					'exclude'           => array( 'custom_class', 'link', 'target', 'margin', 'size' ),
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
                    'field_type' => 'textarea_html',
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
                    'field_type' => 'text',
                    'name'       => 'svg_size',
                    'title'      => esc_html__( 'SVG Size', 'marity-core' ),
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
                    'field_type' => 'text',
                    'name'       => 'svg_margin',
                    'title'      => esc_html__( 'SVG Margin(px)', 'marity-core' ),
                    'description'      => esc_html__( 'SVG Margin - 20px 10px', 'marity-core' ),
                    'group'      => esc_html__( 'Icon', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'color',
                    'name'        => 'svg_color',
                    'title'       => esc_html__( 'Icon Color', 'marity-core' ),
                    'description' => esc_html__( 'In order for color to work, you need to set inline style fill or stroke to currentColor for all svg elements on which you want to allow color change.', 'marity-core' ),
                    'group'       => esc_html__( 'Icon Style', 'marity-core' ),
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
					'name'       => 'title',
					'title'      => esc_html__( 'Title', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'title_tag',
					'title'         => esc_html__( 'Title Tag', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'title_tag' ),
					'default_value' => 'p',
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
                    'name'       => 'title_margin',
                    'title'      => esc_html__( 'Title Margin(px)', 'marity-core' ),
                    'description'      => esc_html__( 'Title Margin - 20px 10px', 'marity-core' ),
                    'group'      => esc_html__( 'Title Style', 'marity-core' ),
                )
            );
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'marity_core_icon_list_item', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
			$atts['holder_styles']  = $this->get_holder_styles( $atts );
			$atts['title_styles']   = $this->get_title_styles( $atts );
			$atts['icon_params']    = $this->generate_icon_params( $atts );
            $atts['svg_styles']     = $this->get_svg_styles( $atts );

			return marity_core_get_template_part( 'shortcodes/icon-list-item', 'templates/icon-list-item', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = array();

			$holder_classes[] = 'qodef-icon-list-item';
			$holder_classes[] = ! empty( $atts['icon_type'] ) ? 'qodef-icon--' . $atts['icon_type'] : '';

			return implode( ' ', $holder_classes );
		}

		private function get_holder_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['item_margin_bottom'] ) {
				if ( qode_framework_string_ends_with_space_units( $atts['item_margin_bottom'] ) ) {
					$styles[] = 'margin-bottom: ' . $atts['item_margin_bottom'];
				} else {
					$styles[] = 'margin-bottom: ' . intval( $atts['item_margin_bottom'] ) . 'px';
				}
			}

			return $styles;
		}

		private function get_title_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['title_color'] ) ) {
				$styles[] = 'color: ' . $atts['title_color'];
			}

            if ( ! empty( $atts['title_margin'] ) ) {
                $styles[] = 'margin: ' . $atts['title_margin'];
            }

			return $styles;
		}

		private function generate_icon_params( $atts ) {
			$params = $this->populate_imported_shortcode_atts(
				array(
					'shortcode_base' => 'marity_core_icon',
					'exclude'        => array( 'custom_class', 'link', 'target', 'margin', 'size' ),
					'atts'           => $atts,
				)
			);

			return $params;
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

            if ( ! empty( $atts['svg_margin'] ) ) {
                $styles[] = 'margin: ' . $atts['svg_margin'];
            }

            if ( ! empty( $atts['svg_color'] ) ) {
                $styles[] = 'color: ' . $atts['svg_color'];
            }

            return $styles;
        }
	}
}
