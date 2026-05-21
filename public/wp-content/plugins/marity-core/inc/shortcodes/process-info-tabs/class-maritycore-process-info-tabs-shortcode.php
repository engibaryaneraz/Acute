<?php

if ( ! function_exists( 'marity_core_add_process_info_tabs_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_process_info_tabs_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Process_Info_Tabs_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_process_info_tabs_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Process_Info_Tabs_Shortcode extends MarityCore_List_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'marity_core_filter_process_info_tabs_layouts', array() ) );

			$options_map   = marity_core_get_variations_options_map( $this->get_layouts() );
			$default_value = $options_map['default_value'];
			$this->set_extra_options( apply_filters( 'marity_core_filter_process_info_tabs_extra_options', array(), $default_value ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/process-info-tabs' );
			$this->set_base( 'marity_core_process_info_tabs' );
			$this->set_name( esc_html__( 'Process Info Tabs', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds process info tabs holder', 'marity-core' ) );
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
                    'field_type' => 'select',
                    'name'       => 'skin',
                    'title'      => esc_html__( 'Skin', 'marity-core' ),
                    'options'    => marity_core_get_select_type_options_pool( 'shortcode_skin' ),
                    'dependency'    => array(
                        'hide' => array(
                            'layout' => array(
                                'values'        => array('gradient-overlay'),
                                'default_value' => 'gradient-overlay',
                            )
                        ),
                    ),
                )
            );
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
                    'name'          => 'behavior',
                    'title'         => esc_html__( 'Behavior', 'marity-core' ),
                    'options'       => array(
                        ''              => esc_html__( 'Default', 'marity-core' ),
                        'indent-slider' => esc_html__( 'Indent Slider', 'marity-core' ),
                    ),
                    'default_value' => '',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'slides_per_view',
                    'title'         => esc_html__( 'Slides Per View', 'marity-core' ),
                    'options'       => array(
                        'two'   => esc_html__( 'Two', 'marity-core' ),
                        'three' => esc_html__( 'Three', 'marity-core' ),
                        'four'  => esc_html__( 'Four', 'marity-core' ),
                    ),
                    'default_value' => 'two',
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'slider_loop',
                    'title'      => esc_html__( 'Enable Slider Loop', 'marity-core' ),
                    'options'    => marity_core_get_select_type_options_pool( 'yes_no' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'slider_autoplay',
                    'title'      => esc_html__( 'Enable Slider Autoplay', 'marity-core' ),
                    'options'    => marity_core_get_select_type_options_pool( 'yes_no' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'slider_speed',
                    'title'       => esc_html__( 'Slide Duration', 'marity-core' ),
                    'description' => esc_html__( 'Default value is 5000 (ms)', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'slider_speed_animation',
                    'title'       => esc_html__( 'Slide Animation Duration', 'marity-core' ),
                    'description' => esc_html__( 'Speed of slide animation in milliseconds. Default value is 800.', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'slider_drag_cursor',
                    'title'         => esc_html__( 'Show Drag Cursor', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'slider_navigation',
                    'title'      => esc_html__( 'Show Slider Navigation', 'marity-core' ),
                    'options'    => marity_core_get_select_type_options_pool( 'yes_no' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'slider_pagination',
                    'title'      => esc_html__( 'Show Slider Pagination', 'marity-core' ),
                    'options'    => marity_core_get_select_type_options_pool( 'yes_no' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'count_elements',
                    'title'         => esc_html__( 'Count Elements', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'yes',
                    'dependency'    => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => array('periodic-table', 'gradient-overlay'),
                                'default_value' => 'horizontal',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'appearance',
                    'title'         => esc_html__( 'Appearance', 'marity-core' ),
                    'options'       => array(
                        'glossy'      => esc_html__( 'Glossy', 'marity-core' ),
                        'morph'       => esc_html__( 'Morph', 'marity-core' ),
                        'transparent' => esc_html__( 'Transparent', 'marity-core' ),
                    ),
                    'default_value' => 'glossy',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'hide_borders',
                    'title'         => esc_html__( 'Hide Borders', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'dependency'    => array(
                        'show' => array(
                            'appearance' => array(
                                'values'        => 'glossy',
                                'default_value' => 'glossy',
                            )
                        ),
                    ),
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
                    'field_type'    => 'select',
                    'name'          => 'enable_min_height',
                    'title'         => esc_html__( 'Enable Min Height', 'marity-core' ),
                    'description'   => esc_html__( 'Enable Min Height for larger screens', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'dependency'    => array(
                        'show' => array(
                            'layout' => array(
                                'values'        => array('horizontal', 'indent-slider'),
                                'default_value' => 'horizontal',
                            )
                        ),
                    ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'columns',
					'title'         => esc_html__( 'Number of Columns', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'columns_number', false, array( '6' ) ),
					'default_value' => '3',
                    'dependency'    => array(
                        'hide' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
				)
			);
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'columns_responsive',
                    'title'         => esc_html__( 'Columns Responsive', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'columns_responsive' ),
                    'default_value' => 'predefined',
                    'dependency'    => array(
                        'hide' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'columns_1440',
                    'title'         => esc_html__( 'Number of Columns 1367px - 1440px', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'columns_number' ),
                    'default_value' => '3',
                    'dependency'    => array(
                        'show' => array(
                            'columns_responsive' => array(
                                'values'        => 'custom',
                                'default_value' => '3',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'columns_1366',
                    'title'         => esc_html__( 'Number of Columns 1025px - 1366px', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'columns_number' ),
                    'default_value' => '3',
                    'dependency'    => array(
                        'show' => array(
                            'columns_responsive' => array(
                                'values'        => 'custom',
                                'default_value' => '3',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'columns_1024',
                    'title'         => esc_html__( 'Number of Columns 769px - 1024px', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'columns_number' ),
                    'default_value' => '3',
                    'dependency'    => array(
                        'show' => array(
                            'columns_responsive' => array(
                                'values'        => 'custom',
                                'default_value' => '3',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'columns_768',
                    'title'         => esc_html__( 'Number of Columns 681px - 768px', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'columns_number' ),
                    'default_value' => '3',
                    'dependency'    => array(
                        'show' => array(
                            'columns_responsive' => array(
                                'values'        => 'custom',
                                'default_value' => '3',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'columns_680',
                    'title'         => esc_html__( 'Number of Columns 481px - 680px', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'columns_number' ),
                    'default_value' => '3',
                    'dependency'    => array(
                        'show' => array(
                            'columns_responsive' => array(
                                'values'        => 'custom',
                                'default_value' => '3',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'columns_480',
                    'title'         => esc_html__( 'Number of Columns 0 - 480px', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'columns_number' ),
                    'default_value' => '3',
                    'dependency'    => array(
                        'show' => array(
                            'columns_responsive' => array(
                                'values'        => 'custom',
                                'default_value' => '3',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'space',
                    'title'         => esc_html__( 'Space Between Items', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'items_space' ),
                    'default_value' => 'tiny',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'enable_appear',
                    'title'         => esc_html__( 'Appear Animation', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'appear_delay',
                    'title'         => esc_html__( 'Appear Delay', 'marity-core' ),
                    'description'   => esc_html__( 'Set option if content is placed on top of the page', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'enable_appear' => array(
                                'values' => 'yes',
                                'default_value' => '',
                            )
                        ),
                    ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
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
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'slider_supertitle',
                    'title'      => esc_html__( 'Slider Supertitle', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'show_top_info',
                    'title'         => esc_html__( 'Show Top Info', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'yes_no', false ),
                    'default_value' => 'yes',
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'slider_title',
                    'title'      => esc_html__( 'Slider Title', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'margin_slider_title',
                    'title'      => esc_html__( 'Slider Title Margin', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'behavior' => array(
                                'values'        => 'indent-slider',
                                'default_value' => '',
                            )
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'process_items_supertitle_tag',
                    'title'         => esc_html__( 'Process Items Supertitle Tag', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'title_tag' ),
                    'default_value' => 'p',
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'process_items_title_tag',
                    'title'         => esc_html__( 'Process Items Title Tag', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'title_tag' ),
                    'default_value' => 'h5',
                )
            );
			$this->set_option(
				array(
					'field_type' => 'repeater',
					'name'       => 'children',
					'title'      => esc_html__( 'Process Items', 'marity-core' ),
					'items'      => array(
                        array(
                            'field_type' => 'color',
                            'name'       => 'box_color',
                            'title'      => esc_html__( 'Box Color', 'marity-core' ),
                        ),
                        array(
                            'field_type' => 'color',
                            'name'       => 'box_border_color',
                            'title'      => esc_html__( 'Box Border Color', 'marity-core' ),
                        ),
                        array(
                            'field_type'  => 'select',
                            'name'        => 'morph_shape',
                            'title'       => esc_html__( 'Morph Shape', 'marity-core' ),
                            'description' => esc_html__( 'Choose Shape for Morph Appearance', 'marity-core' ),
                            'options'     => array(
                                'type-1' => esc_html__( 'Type 1', 'marity-core' ),
                                'type-2' => esc_html__( 'Type 2', 'marity-core' ),
                                'type-3' => esc_html__( 'Type 3', 'marity-core' ),
                            ),
                            'default_value' => 'type-1',
                        ),
                        array(
                            'field_type' => 'color',
                            'name'       => 'morph_color',
                            'title'      => esc_html__( 'Morph Color', 'marity-core' ),
                        ),
                        array(
                            'field_type' => 'text',
                            'name'       => 'supertitle',
                            'title'      => esc_html__( 'Supertitle', 'marity-core' ),
                        ),
						array(
							'field_type' => 'text',
							'name'       => 'title',
							'title'      => esc_html__( 'Title', 'marity-core' ),
						),
						array(
							'field_type' => 'textarea',
							'name'       => 'text',
							'title'      => esc_html__( 'Text', 'marity-core' ),
						),
                        array(
                            'field_type' => 'text',
                            'name'       => 'button_text',
                            'title'      => esc_html__( 'Button Text', 'marity-core' ),
                        ),
                        array(
                            'field_type' => 'text',
                            'name'       => 'button_link',
                            'title'      => esc_html__( 'Button Link', 'marity-core' ),
                        ),
                        array(
                            'field_type'    => 'select',
                            'name'          => 'button_link_target',
                            'title'         => esc_html__( 'Button Link Target', 'marity-core' ),
                            'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
                            'default_value' => '_self',
                        ),
                        array(
                            'field_type'    => 'text',
                            'name'          => 'overlay_link',
                            'title'         => esc_html__( 'Overlay Link', 'marity-core' ),
                            'description'   => esc_html__( 'Applicable for Gradient Overlay Layout', 'marity-core' ),
                        ),
                        array(
                            'field_type'    => 'select',
                            'name'          => 'overlay_link_target',
                            'title'         => esc_html__( 'Overlay Link Target', 'marity-core' ),
                            'description'   => esc_html__( 'Applicable for Gradient Overlay Layout', 'marity-core' ),
                            'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
                            'default_value' => '_self',
                        ),
					),
				)
			);
			$this->map_extra_options();
		}

		public function render( $options, $content = null ) {
			parent::render( $options );

			$atts                    = $this->get_atts();

            if ( 'indent-slider' === $atts['behavior'] ) {
                $atts['columns_responsive'] = 'custom';
                $atts['slider_centered']    = 'no';

                if ( 'two' === $atts['slides_per_view'] ) {
                    $atts['columns']            = 1.89;
                    $atts['columns_1440']       = 1.89;
                    $atts['columns_1366']       = 1.89;
                    $atts['columns_1024']       = 1.89;
                    $atts['columns_768']        = 1.89;
                    $atts['columns_680']        = 1;
                    $atts['columns_480']        = 1;
                } elseif ( 'three' === $atts['slides_per_view'] ) {
                    $atts['columns']            = 2.41;
                    $atts['columns_1440']       = 2.41;
                    $atts['columns_1366']       = 2.41;
                    $atts['columns_1024']       = 2.41;
                    $atts['columns_768']        = 2.41;
                    $atts['columns_680']        = 1;
                    $atts['columns_480']        = 1;
                } elseif ( 'four' === $atts['slides_per_view'] ) {
                    $atts['columns']            = 4.37;
                    $atts['columns_1440']       = 4.37;
                    $atts['columns_1366']       = 3.37;
                    $atts['columns_1024']       = 1.37;
                    $atts['columns_768']        = 1.37;
                    $atts['columns_680']        = 1;
                    $atts['columns_480']        = 1;
                }
            }

			$atts['items']           = $this->parse_repeater_items( $atts['children'] );
			$atts['holder_classes']  = $this->get_holder_classes( $atts );
            $atts['item_classes']    = $this->get_item_classes( $atts );
            $atts['slider_attr']     = $this->get_slider_data( $atts );
            $atts['top_info_styles'] = $this->get_top_info_styles( $atts );
			$atts['this_shortcode']  = $this;
			$atts['this_object']     = $this;

            if ( ! empty( $atts['behavior'] ) && 'indent-slider' === $atts['behavior'] ) {
                return marity_core_get_template_part( 'shortcodes/process-info-tabs', '/variations/' . 'indent-slider' . '/templates/' . 'indent-slider', '', $atts );
            }

			return marity_core_get_template_part( 'shortcodes/process-info-tabs', '/variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-process-info-tabs';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
            $holder_classes[] = ! empty( $atts['behavior'] ) ? 'qodef-behavior--' . $atts['behavior'] : '';
            $holder_classes[] = ! empty( $atts['appearance'] ) ? 'qodef-appearance--' . $atts['appearance'] : '';
            $holder_classes[] = ! empty( $atts['hide_borders'] ) ? 'qodef-hide-borders--' . $atts['hide_borders'] : '';
            $holder_classes[] = ! empty( $atts['count_elements'] ) ? 'qodef-count-elements--' . $atts['count_elements'] : '';
            $holder_classes[] = ! empty ( $atts['enable_appear'] ) && $atts['enable_appear'] == 'yes' ? 'qodef--has-appear' : '';
            $holder_classes[] = ! empty ( $atts['appear_delay'] ) && $atts['appear_delay'] == 'yes' ? 'qodef--appear-delay' : '';
            $holder_classes[] = ! empty( $atts['skin'] ) ? 'qodef-skin--' . $atts['skin'] : '';
            $holder_classes[] = ! empty( $atts['enable_min_height'] ) ? 'qodef-enable-min-height--' . $atts['enable_min_height'] : '';

            if ( isset( $atts['slider_drag_cursor'] ) && 'yes' === $atts['slider_drag_cursor'] ) {
                $holder_classes[] = 'qodef--drag-cursor';
            }

			if ( ! empty( $atts['items'] ) ) {
				$number_of_items = count( $atts['items'] );

				$holder_classes[] = 'qodef-items--' . $number_of_items;

				if ( 0 !== $number_of_items % 2 ) {
					$holder_classes[] = 'qodef-no-of-items--odd';
				}
			}

			if ( ! empty( $atts['columns'] ) ) {
				$holder_classes[] = 'qodef-grid';
				$holder_classes[] = 'qodef-layout--columns';
				$holder_classes[] = 'qodef-col-num--' . $atts['columns'];
                $holder_classes[] = ! empty( $atts['space'] ) ? 'qodef-gutter--' . $atts['space'] : '';

                if ( ! empty( $atts['columns_responsive'] ) && 'custom' === $atts['columns_responsive'] ) {
                    $holder_classes[] = 'qodef-responsive--custom';
                    $holder_classes[] = ! empty( $atts['columns_1440'] ) ? 'qodef-col-num--1440--' . $atts['columns_1440'] : 'qodef-col-num--1440--' . $atts['columns'];
                    $holder_classes[] = ! empty( $atts['columns_1366'] ) ? 'qodef-col-num--1366--' . $atts['columns_1366'] : 'qodef-col-num--1366--' . $atts['columns'];
                    $holder_classes[] = ! empty( $atts['columns_1024'] ) ? 'qodef-col-num--1024--' . $atts['columns_1024'] : 'qodef-col-num--1024--' . $atts['columns'];
                    $holder_classes[] = ! empty( $atts['columns_768'] ) ? 'qodef-col-num--768--' . $atts['columns_768'] : 'qodef-col-num--768--' . $atts['columns'];
                    $holder_classes[] = ! empty( $atts['columns_680'] ) ? 'qodef-col-num--680--' . $atts['columns_680'] : 'qodef-col-num--680--' . $atts['columns'];
                    $holder_classes[] = ! empty( $atts['columns_480'] ) ? 'qodef-col-num--480--' . $atts['columns_480'] : 'qodef-col-num--480--' . $atts['columns'];
                } else {
                    $holder_classes[] = 'qodef-responsive--predefined';
                }
			}

            if ( ! empty( $atts['behavior'] ) && 'indent-slider' === $atts['behavior'] ) {
                $holder_classes[] = 'qodef-swiper-container';
            }

			return implode( ' ', $holder_classes );
		}

        public function get_item_classes( $atts ) {
            $item_classes   = $this->init_item_classes();
            $item_classes[] = 'qodef-process-info-tabs-item-holder';

            $list_item_classes = $this->get_list_item_classes( $atts );

            $item_classes = array_merge( $item_classes, $list_item_classes );

            return implode( ' ', $item_classes );
        }

        public function get_box_styles( $item ) {
            $styles = array();

            if ( ! empty( $item['box_color'] ) ) {
                $styles[] = 'background-color: ' . $item['box_color'];
            }

            if ( ! empty( $item['box_border_color'] ) ) {
                $styles[] = 'border-color: ' . $item['box_border_color'];
            }

            return $styles;
        }

        public function generate_morph_shape( $item ) {
            $shape_type = $item['morph_shape'];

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

            $shape_type = $item['morph_shape'];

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

            if ( ! empty( $item['morph_color'] ) ) {
                $styles[] = 'color: ' . $item['morph_color'];
            }

            return $styles;
        }

        public function get_slider_title_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['margin_slider_title'] ) ) {
                $styles[] = 'margin: ' . $atts['margin_slider_title'];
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
