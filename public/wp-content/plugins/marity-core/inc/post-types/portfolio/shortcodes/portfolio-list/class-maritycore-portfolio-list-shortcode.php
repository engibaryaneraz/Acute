<?php

if ( ! function_exists( 'marity_core_add_portfolio_list_shortcode' ) ) {
	/**
	 * Function that isadding shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes - Array of registered shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_portfolio_list_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Portfolio_List_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_portfolio_list_shortcode' );
}

if ( class_exists( 'MarityCore_List_Shortcode' ) ) {
	class MarityCore_Portfolio_List_Shortcode extends MarityCore_List_Shortcode {

		public function __construct() {
			$this->set_post_type( 'portfolio-item' );
			$this->set_post_type_taxonomy( 'portfolio-category' );
			$this->set_post_type_additional_taxonomies( array( 'portfolio-tag' ) );
			$this->set_layouts( apply_filters( 'marity_core_filter_portfolio_list_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'marity_core_filter_portfolio_list_extra_options', array() ) );
			$this->set_hover_animation_options( apply_filters( 'marity_core_filter_portfolio_list_hover_animation_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_CPT_URL_PATH . '/portfolio/shortcodes/portfolio-list' );
			$this->set_base( 'marity_core_portfolio_list' );
			$this->set_name( esc_html__( 'Portfolio List', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays list of portfolios', 'marity-core' ) );
			$this->set_scripts( apply_filters( 'marity_core_filter_portfolio_list_register_assets', array() ) );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'marity-core' ),
				)
			);
			$this->map_list_options(
                array(
                    'include_behavior'      => array( 'indent-slider' => esc_html__( 'Indent Slider', 'marity-core' ) ),
                    'include_slider_option' => array(
                        'slider_mousewheel_navigation',
                        'slider_drag_cursor',
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'enable_top_info',
                    'title'         => esc_html__( 'Enable Top Info', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'group'         => esc_html__( 'Top Info', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'top_info_padding',
                    'title'       => esc_html__( 'Top Info Padding', 'marity-core' ),
                    'description' => esc_html__( 'Insert padding in format: top right bottom left (applicable on tablet screen sizes and above).', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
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
                    'name'          => 'top_info_title',
                    'title'         => esc_html__( 'Top Info Title', 'marity-core' ),
                    'default_value' => esc_html__( 'Work and Projects', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'top_info_supertitle',
                    'title'         => esc_html__( 'Top Info Supertitle', 'marity-core' ),
                    'default_value' => esc_html__( 'Our Work', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'top_info_more_text',
                    'title'         => esc_html__( 'Top Info More Text', 'marity-core' ),
                    'default_value' => esc_html__( 'Read All', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'top_info_more_link',
                    'title'         => esc_html__( 'Top Info More Link', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'top_info_more_target',
                    'title'         => esc_html__( 'Top Info More Target', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
                    'default_value' => '_self',
                    'dependency'    => array(
                        'show' => array(
                            'enable_top_info' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                    'group'      => esc_html__( 'Top Info', 'marity-core' ),
                )
            );
			$this->map_query_options( array( 'post_type' => $this->get_post_type() ) );
			$this->map_layout_options(
				array(
					'layouts'                 => $this->get_layouts(),
					'hover_animations'        => $this->get_hover_animation_options(),
                    'default_value_title_tag' => 'h5',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'custom_margin',
					'title'         => esc_html__( 'Use Item Custom Margin', 'marity-core' ),
					'description'   => esc_html__( 'If you set this option to “Yes”, the margin values defined in the Portfolio Item Custom Margin field will be applied', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
					'default_value' => 'no',
					'dependency'    => array(
						'show' => array(
							'behavior' => array(
								'values'        => array( 'columns', 'masonry' ),
								'default_value' => 'columns',
							),
						),
					),
					'group'         => esc_html__( 'Layout', 'marity-core' ),
				)
			);
			$this->map_additional_options();
			$this->map_extra_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'marity_core_portfolio_list', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function load_assets() {
			parent::load_assets();

			do_action( 'marity_core_action_portfolio_list_load_assets', $this->get_atts() );
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts = $this->get_atts();

            if ( 'indent-slider' === $atts['behavior'] ) {
                $atts['columns']            = 2.33;
                $atts['slider_centered']    = 'no';
                $atts['columns_responsive'] = 'custom';
                $atts['columns_1440']       = 2.33;
                $atts['columns_1366']       = 2.33;
                $atts['columns_1024']       = 1.33;
                $atts['columns_768']        = 1.33;
                $atts['columns_680']        = 1;
                $atts['columns_480']        = 1;
            }

			$atts['post_type']       = $this->get_post_type();
			$atts['taxonomy_filter'] = $this->get_post_type_filter_taxonomy( $atts );

			// Additional query args
			$atts['additional_query_args'] = $this->get_additional_query_args( $atts );

			$atts['query_result']    = new \WP_Query( marity_core_get_query_params( $atts ) );
			$atts['holder_classes']  = $this->get_holder_classes( $atts );
            $atts['top_info_styles'] = $this->get_top_info_styles( $atts );
			$atts['slider_attr']     = $this->get_slider_data( $atts );
			$atts['data_attr']       = marity_core_get_pagination_data( MARITY_CORE_REL_PATH, 'post-types/portfolio/shortcodes', 'portfolio-list', 'portfolio', $atts );

			$atts['this_shortcode'] = $this;

			return marity_core_get_template_part( 'post-types/portfolio/shortcodes/portfolio-list', 'templates/content', $atts['behavior'], $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-portfolio-list';
            $holder_classes[] = ! empty( $atts['behavior'] ) ? 'qodef-item-behavior--' . $atts['behavior'] : '';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-item-layout--' . $atts['layout'] : '';

			$list_classes            = $this->get_list_classes( $atts );
			$hover_animation_classes = $this->get_hover_animation_classes( $atts );
			$holder_classes          = array_merge( $holder_classes, $list_classes, $hover_animation_classes );

			return implode( ' ', $holder_classes );
		}

		public function get_item_classes( $atts ) {
			$item_classes = $this->init_item_classes();

			$list_item_classes = $this->get_list_item_classes( $atts );

			if ( isset( $atts['custom_margin'] ) && 'yes' === $atts['custom_margin'] ) {
				$list_item_classes[] = 'qodef-custom-margin';
			}

			$item_classes = array_merge( $item_classes, $list_item_classes );

			return implode( ' ', $item_classes );
		}

		public function get_title_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['text_transform'] ) ) {
				$styles[] = 'text-transform: ' . $atts['text_transform'];
			}

			return $styles;
		}

		public function get_list_item_style( $atts ) {
			$styles = array();

			if ( isset( $atts['custom_margin'] ) && 'yes' === $atts['custom_margin'] ) {
				$margin = get_post_meta( get_the_ID(), 'qodef_portfolio_item_padding', true );

				if ( isset( $margin ) && '' !== $margin ) {
					$styles[] = 'margin: ' . get_post_meta(get_the_ID(), 'qodef_portfolio_item_padding', true);
				}
			}

			return $styles;
		}

        public function get_top_info_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['top_info_padding'] ) ) {
                $styles[] = 'padding: ' . $atts['top_info_padding'];
            }

            return $styles;
        }
	}
}
