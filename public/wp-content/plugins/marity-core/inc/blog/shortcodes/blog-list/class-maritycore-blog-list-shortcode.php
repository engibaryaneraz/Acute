<?php

if ( ! function_exists( 'marity_core_add_blog_list_shortcode' ) ) {
	/**
	 * Function that isadding shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes - Array of registered shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_blog_list_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Blog_List_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_blog_list_shortcode' );
}

if ( class_exists( 'MarityCore_List_Shortcode' ) ) {
	class MarityCore_Blog_List_Shortcode extends MarityCore_List_Shortcode {

		public function __construct() {
			$this->set_post_type( 'post' );
			$this->set_post_type_taxonomy( 'category' );
			$this->set_post_type_additional_taxonomies( array( 'post_tag' ) );
			$this->set_layouts( apply_filters( 'marity_core_filter_blog_list_layouts', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_INC_URL_PATH . '/blog/shortcodes/blog-list' );
			$this->set_base( 'marity_core_blog_list' );
			$this->set_name( esc_html__( 'Blog List', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that displays list of blog posts', 'marity-core' ) );
			$this->set_scripts(
				apply_filters( 'marity_core_filter_blog_list_register_scripts', array() )
			);
			$this->set_necessary_styles(
				apply_filters( 'marity_core_filter_blog_list_register_styles', array() )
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
                    'field_type' => 'select',
                    'name'       => 'skin',
                    'title'      => esc_html__( 'Skin', 'marity-core' ),
                    'options'    => marity_core_get_select_type_options_pool( 'shortcode_skin' ),
                    'group'         => esc_html__( 'Layout', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => 'compact',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'enable_top_info',
                    'title'         => esc_html__( 'Enable Top Info', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes' ),
                    'default_value' => '',
                    'group'         => esc_html__( 'Top Info', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'top_info_title',
                    'title'         => esc_html__( 'Top Info Title', 'marity-core' ),
                    'default_value' => esc_html__( 'News & Stories', 'marity-core' ),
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
                    'name'          => 'top_info_subtitle',
                    'title'         => esc_html__( 'Top Info Subtitle', 'marity-core' ),
                    'default_value' => esc_html__( 'Whats New', 'marity-core' ),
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
			$this->map_list_options();
			$this->map_query_options();
			$this->map_layout_options(
				array(
					'layouts' => $this->get_layouts(),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'excerpt_length',
					'title'      => esc_html__( 'Excerpt Length', 'marity-core' ),
					'group'      => esc_html__( 'Layout', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'hidden',
					'name'       => 'is_widget_element',
					'title'      => esc_html__( 'Is Shortcode Widget', 'marity-core' ),
				)
			);
			$this->map_additional_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'marity_core_blog_list', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function load_assets() {
			parent::load_assets();

			$is_allowed = apply_filters( 'marity_core_filter_load_blog_list_assets', false, $this->get_atts() );

			if ( $is_allowed ) {
				wp_enqueue_style( 'wp-mediaelement' );
				wp_enqueue_script( 'wp-mediaelement' );
				wp_enqueue_script( 'mediaelement-vimeo' );
			}
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts = $this->get_atts();

			$atts['post_type']       = $this->get_post_type();
			$atts['taxonomy_filter'] = $this->get_post_type_filter_taxonomy( $atts );

			// Additional query args
			$atts['additional_query_args'] = $this->get_additional_query_args( $atts );

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
			$atts['query_result']   = new \WP_Query( marity_core_get_query_params( $atts ) );
			$atts['slider_attr']    = $this->get_slider_data( $atts );
			$atts['data_attr']      = marity_core_get_pagination_data( MARITY_CORE_REL_PATH, 'blog/shortcodes', 'blog-list', 'post', $atts );

			$atts['this_shortcode'] = $this;

			return marity_core_get_template_part( 'blog/shortcodes/blog-list', 'templates/content', $atts['behavior'], $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-blog';
			if ( ! empty( $atts['layout'] ) && 'standard' === $atts['layout'] ) {
				$holder_classes[] = 'qodef--list';
			}
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-item-layout--' . $atts['layout'] : '';
            $holder_classes[] = isset( $atts['skin'] ) && ! empty( $atts['skin'] ) ? 'qodef-skin--' . $atts['skin'] : '';

			$list_classes   = $this->get_list_classes( $atts );
			$holder_classes = array_merge( $holder_classes, $list_classes );

			return implode( ' ', $holder_classes );
		}

		public function get_item_classes( $atts ) {
			$item_classes = $this->init_item_classes();

			$item_classes[] = 'qodef-blog-item';

			$list_item_classes = $this->get_list_item_classes( $atts );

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

        public function get_category_color( $atts ) {
            $category_color = array();

            $category_color = qode_framework_get_option_value( 'category', 'taxonomy', 'qodef_post_category_color', '', '' );

            return $category_color;
        }
	}
}
