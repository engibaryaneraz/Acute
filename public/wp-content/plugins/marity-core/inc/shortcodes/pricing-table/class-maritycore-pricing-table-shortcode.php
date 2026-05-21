<?php

if ( ! function_exists( 'marity_core_add_pricing_table_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_pricing_table_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Pricing_Table_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_pricing_table_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Pricing_Table_Shortcode extends MarityCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'marity_core_filter_pricing_table_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'marity_core_filter_pricing_table_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/pricing-table' );
			$this->set_base( 'marity_core_pricing_table' );
			$this->set_name( esc_html__( 'Pricing Table', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds pricing table element', 'marity-core' ) );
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
                    'field_type'    => 'select',
                    'title'         => esc_html__( 'Show Glossy Box', 'marity-core' ),
                    'name'          => 'glossy_box',
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'yes',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'show_morph_shape',
                    'title'         => esc_html__( 'Show Morph Shape', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'select',
                    'name'        => 'morph_shape',
                    'title'       => esc_html__( 'Morp Shape', 'marity-core' ),
                    'description' => esc_html__( 'Choose Shape for Morph Appearance', 'marity-core' ),
                    'options'     => array(
                        'type-1' => esc_html__( 'Type 1', 'marity-core' ),
                        'type-2' => esc_html__( 'Type 2', 'marity-core' ),
                        'type-3' => esc_html__( 'Type 3', 'marity-core' ),
                    ),
                    'default_value' => 'type-1',
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'morph_color',
                    'title'      => esc_html__( 'Morph Color', 'marity-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'featured_table',
					'title'         => esc_html__( 'Featured Table', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'no_yes' ),
					'default_value' => 'no',
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'table_background_color',
					'title'      => esc_html__( 'Background Color', 'marity-core' ),
					'group'      => esc_html__( 'Content Style', 'marity-core' ),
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
					'field_type' => 'color',
					'name'       => 'title_color',
					'title'      => esc_html__( 'Title Color', 'marity-core' ),
					'group'      => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'price',
					'title'         => esc_html__( 'Price', 'marity-core' ),
					'default_value' => esc_html__( '99', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'price_color',
					'title'      => esc_html__( 'Price Color', 'marity-core' ),
					'group'      => esc_html__( 'Price Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'currency',
					'title'         => esc_html__( 'Currency', 'marity-core' ),
					'default_value' => esc_html__( '$', 'marity-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'period',
                    'title'         => esc_html__( 'Period', 'marity-core' ),
                    'default_value' => esc_html__( 'Monthly', 'marity-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'currency_color',
					'title'      => esc_html__( 'Currency Color', 'marity-core' ),
					'group'      => esc_html__( 'Currency Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'html',
					'name'          => 'content',
					'title'         => esc_html__( 'Content', 'marity-core' ),
					'default_value' => esc_html__( 'Contrary to popular belief, Lorem Ipsum is not simply random text.', 'marity-core' ),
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
			$this->map_extra_options();
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']  = $this->get_holder_classes( $atts );
			$atts['holder_styles']   = $this->get_holder_styles( $atts );
			$atts['title_styles']    = $this->get_title_styles( $atts );
			$atts['price_styles']    = $this->get_price_styles( $atts );
			$atts['currency_styles'] = $this->get_currency_styles( $atts );
			$atts['button_params']   = $this->generate_button_params( $atts );
			$atts['content']         = $this->get_editor_content( $content, $options );
            $atts['this_shortcode']  = $this;

			return marity_core_get_template_part( 'shortcodes/pricing-table', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-pricing-table';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['featured_table'] ) && 'yes' === $atts['featured_table'] ? 'qodef-status--featured' : 'qodef-status--regular';
            $holder_classes[] = ! empty( $atts['glossy_box'] ) ? 'qodef-glossy-box--' . $atts['glossy_box'] : '';
            $holder_classes[] = ! empty( $atts['decoration_line_bulb'] ) ? 'qodef-line-bulb--' . $atts['decoration_line_bulb'] : '';

			return implode( ' ', $holder_classes );
		}

		private function get_holder_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['table_background_color'] ) ) {
				$styles[] = 'background-color: ' . $atts['table_background_color'];
			}

			return $styles;
		}

        public function generate_morph_shape( $item ) {
            $shape_type = $item;

            if ( ! empty( $shape_type ) ) {
                switch ( $shape_type ) {
                    case 'type-1':
                        return marity_core_get_svg_icon('morph-shape-1');
                        break;
                    case 'type-2':
                        return marity_core_get_svg_icon('morph-shape-2');
                        break;
                    case 'type-3':
                        return marity_core_get_svg_icon('morph-shape-3');
                        break;
                }
            } else {
                $shape_type = '';
            }

            return $shape_type;
        }

        public function get_morph_holder_classes( $item ) {
            $holder_classes = array();

            $holder_classes[] = 'qodef-svg-morph-holder';

            $shape_type = $item;

            if ( ! empty( $shape_type ) ) {
                switch ( $shape_type ) {
                    case 'type-1':
                        $holder_classes[] = 'qodef-type-1';
                        break;
                    case 'type-2':
                        $holder_classes[] = 'qodef-type-2';
                        break;
                    case 'type-3':
                        $holder_classes[] = 'qodef-type-3';
                        break;
                }
            }

            return implode( ' ', $holder_classes );
        }

        public function get_morph_holder_styles( $item ) {
            $styles = array();

            if ( ! empty( $item ) ) {
                $styles[] = 'color: ' . $item;
            }

            return $styles;
        }

		private function get_title_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['title_color'] ) ) {
				$styles[] = 'color: ' . $atts['title_color'];
			}

			return $styles;
		}

		private function get_price_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['price_color'] ) ) {
				$styles[] = 'color: ' . $atts['price_color'];
			}

			return $styles;
		}

		private function get_currency_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['currency_color'] ) ) {
				$styles[] = 'color: ' . $atts['currency_color'];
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
