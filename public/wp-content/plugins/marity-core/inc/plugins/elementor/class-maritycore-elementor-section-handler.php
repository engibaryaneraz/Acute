<?php

class MarityCore_Elementor_Section_Handler {
	private static $instance;
	public $sections = array();
	public $columns  = array();

	public function __construct() {
		// section extension
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array( $this, 'render_parallax_options' ), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array( $this, 'render_offset_options' ), 10, 2 );
        add_action( 'elementor/element/section/_section_responsive/after_section_end', array( $this, 'render_particles_options' ), 10, 2 );
        add_action( 'elementor/element/section/_section_responsive/after_section_end', array( $this, 'render_blop_options' ), 10, 2 );
        add_action( 'elementor/element/section/_section_responsive/after_section_end', array( $this, 'render_blop_two_options' ), 10, 2 );
		add_action( 'elementor/element/section/_section_responsive/after_section_end', array( $this, 'render_grid_options' ), 10, 2 );
		add_action( 'elementor/frontend/section/before_render', array( $this, 'section_before_render' ) );
		add_action( 'elementor/frontend/element/before_render', array( $this, 'section_before_render' ) );

		// column extension
		add_action( 'elementor/element/column/_section_responsive/after_section_end', array( $this, 'render_background_text_options' ), 10, 2 );
		add_action( 'elementor/frontend/column/before_render', array( $this, 'column_before_render' ) );
		add_action( 'elementor/frontend/element/before_render', array( $this, 'column_before_render' ) );

		// common stuff
		add_action( 'elementor/frontend/before_enqueue_styles', array( $this, 'enqueue_styles' ), 9 );
		add_action( 'elementor/frontend/before_enqueue_scripts', array( $this, 'enqueue_scripts' ), 9 );
	}

	/**
	 * @return MarityCore_Elementor_Section_Handler
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	// section extension
	public function render_parallax_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_parallax',
			array(
				'label' => esc_html__( 'Marity Parallax', 'marity-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$section->add_control(
			'qodef_parallax_type',
			array(
				'label'       => esc_html__( 'Enable Parallax', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'no',
				'options'     => array(
					'no'       => esc_html__( 'No', 'marity-core' ),
					'parallax' => esc_html__( 'Yes', 'marity-core' ),
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_parallax_image',
			array(
				'label'       => esc_html__( 'Parallax Background Image', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'condition'   => array(
					'qodef_parallax_type' => 'parallax',
				),
				'render_type' => 'template',
			)
		);

		$section->end_controls_section();
	}

	public function render_offset_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_offset',
			array(
				'label' => esc_html__( 'Marity Offset Image', 'marity-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$section->add_control(
			'qodef_offset_type',
			array(
				'label'       => esc_html__( 'Enable Offset Image', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'no',
				'options'     => array(
					'no'     => esc_html__( 'No', 'marity-core' ),
					'offset' => esc_html__( 'Yes', 'marity-core' ),
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_image',
			array(
				'label'       => esc_html__( 'Offset Image', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_parallax',
			array(
				'label'       => esc_html__( 'Enable Offset Parallax', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'default'     => 'no',
				'options'     => array(
					'default' => esc_html__( 'Default', 'marity-core' ),
					'no'      => esc_html__( 'No', 'marity-core' ),
					'yes'     => esc_html__( 'Yes', 'marity-core' ),
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_vertical_anchor',
			array(
				'label'       => esc_html__( 'Offset Image Vertical Anchor', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'top',
				'options'     => array(
					'top'    => esc_html__( 'Top', 'marity-core' ),
					'bottom' => esc_html__( 'Bottom', 'marity-core' ),
				),
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_vertical_position',
			array(
				'label'       => esc_html__( 'Offset Image Vertical Position', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '25%',
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_horizontal_anchor',
			array(
				'label'       => esc_html__( 'Offset Image Horizontal Anchor', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'left',
				'options'     => array(
					'left'  => esc_html__( 'Left', 'marity-core' ),
					'right' => esc_html__( 'Right', 'marity-core' ),
				),
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->add_control(
			'qodef_offset_horizontal_position',
			array(
				'label'       => esc_html__( 'Offset Image Horizontal Position', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '25%',
				'condition'   => array(
					'qodef_offset_type' => 'offset',
				),
				'render_type' => 'template',
			)
		);

		$section->end_controls_section();
	}

    public function render_particles_options( $section, $args ) {
        $section->start_controls_section(
            'qodef_particles',
            array(
                'label' => esc_html__( 'Marity Particles', 'marity-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            )
        );

        $section->add_control(
            'qodef_particles_type',
            array(
                'label'       => esc_html__( 'Enable Particles Background', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'no',
                'options'     => array(
                    'no'        => esc_html__( 'No', 'marity-core' ),
                    'particles' => esc_html__( 'Yes', 'marity-core' ),
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_particles_color',
            array(
                'label'       => esc_html__( 'Particles Color', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::COLOR,
                'default'     => '#dbdcdc',
                'condition'   => array(
                    'qodef_particles_type' => 'particles',
                ),
                'render_type' => 'template',
            )
        );

        $section->end_controls_section();
    }

    public function render_blop_options( $section, $args ) {
        $section->start_controls_section(
            'qodef_blop',
            array(
                'label' => esc_html__( 'Marity Blop', 'marity-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            )
        );

        $section->add_control(
            'qodef_blop_type',
            array(
                'label'       => esc_html__( 'Enable Blop', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'no',
                'options'     => array(
                    'no'     => esc_html__( 'No', 'marity-core' ),
                    'blop'   => esc_html__( 'Yes', 'marity-core' ),
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_shape',
            array(
                'label'       => esc_html__( 'Blop Shape', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'shape-1',
                'options'     => array(
                    'shape-1' => esc_html__( 'Shape One', 'marity-core' ),
                    'shape-2' => esc_html__( 'Shape Two', 'marity-core' ),
                    'shape-3' => esc_html__( 'Shape Three', 'marity-core' ),
                ),
                'condition'   => array(
                    'qodef_blop_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_shape_color',
            array(
                'label'       => esc_html__( 'Blop Shape Color', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::COLOR,
                'default'     => '#EBD6C9',
                'condition'   => array(
                    'qodef_blop_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_vertical_anchor',
            array(
                'label'       => esc_html__( 'Blop Vertical Anchor', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'top',
                'options'     => array(
                    'top'    => esc_html__( 'Top', 'marity-core' ),
                    'bottom' => esc_html__( 'Bottom', 'marity-core' ),
                ),
                'condition'   => array(
                    'qodef_blop_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_vertical_position',
            array(
                'label'       => esc_html__( 'Blop Vertical Position', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '25%',
                'condition'   => array(
                    'qodef_blop_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_horizontal_anchor',
            array(
                'label'       => esc_html__( 'Blop Horizontal Anchor', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'left',
                'options'     => array(
                    'left'  => esc_html__( 'Left', 'marity-core' ),
                    'right' => esc_html__( 'Right', 'marity-core' ),
                ),
                'condition'   => array(
                    'qodef_blop_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_horizontal_position',
            array(
                'label'       => esc_html__( 'Blop Horizontal Position', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '-25%',
                'condition'   => array(
                    'qodef_blop_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->end_controls_section();
    }

    public function render_blop_two_options( $section, $args ) {
        $section->start_controls_section(
            'qodef_blop_two',
            array(
                'label' => esc_html__( 'Marity Blop Two', 'marity-core' ),
                'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
            )
        );

        $section->add_control(
            'qodef_blop_two_type',
            array(
                'label'       => esc_html__( 'Enable Blop Two', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'no',
                'options'     => array(
                    'no'     => esc_html__( 'No', 'marity-core' ),
                    'blop'   => esc_html__( 'Yes', 'marity-core' ),
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_two_shape',
            array(
                'label'       => esc_html__( 'Blop Two Shape', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'shape-1',
                'options'     => array(
                    'shape-1' => esc_html__( 'Shape One', 'marity-core' ),
                    'shape-2' => esc_html__( 'Shape Two', 'marity-core' ),
                    'shape-3' => esc_html__( 'Shape Three', 'marity-core' ),
                ),
                'condition'   => array(
                    'qodef_blop_two_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_two_shape_color',
            array(
                'label'       => esc_html__( 'Blop Two Shape Color', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::COLOR,
                'default'     => '#c7d1d5',
                'condition'   => array(
                    'qodef_blop_two_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_two_vertical_anchor',
            array(
                'label'       => esc_html__( 'Blop Two Vertical Anchor', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'top',
                'options'     => array(
                    'top'    => esc_html__( 'Top', 'marity-core' ),
                    'bottom' => esc_html__( 'Bottom', 'marity-core' ),
                ),
                'condition'   => array(
                    'qodef_blop_two_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_two_vertical_position',
            array(
                'label'       => esc_html__( 'Blop Two Vertical Position', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '25%',
                'condition'   => array(
                    'qodef_blop_two_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_two_horizontal_anchor',
            array(
                'label'       => esc_html__( 'Blop Two Horizontal Anchor', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::SELECT,
                'default'     => 'right',
                'options'     => array(
                    'left'  => esc_html__( 'Left', 'marity-core' ),
                    'right' => esc_html__( 'Right', 'marity-core' ),
                ),
                'condition'   => array(
                    'qodef_blop_two_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->add_control(
            'qodef_blop_two_horizontal_position',
            array(
                'label'       => esc_html__( 'Blop Two Horizontal Position', 'marity-core' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => '-25%',
                'condition'   => array(
                    'qodef_blop_two_type' => 'blop',
                ),
                'render_type' => 'template',
            )
        );

        $section->end_controls_section();
    }

	public function render_grid_options( $section, $args ) {
		$section->start_controls_section(
			'qodef_grid_row',
			array(
				'label' => esc_html__( 'Marity Grid', 'marity-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$section->add_control(
			'qodef_enable_grid_row',
			array(
				'label'        => esc_html__( 'Make this row "In Grid"', 'marity-core' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => '',
				'options'      => array(
					''   => esc_html__( 'No', 'marity-core' ),
					'grid' => esc_html__( 'Yes', 'marity-core' ),
				),
				'prefix_class' => 'qodef-elementor-content-',
			)
		);

		$section->add_control(
			'qodef_grid_row_behavior',
			array(
				'label'        => esc_html__( 'Grid Row Behavior', 'marity-core' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => '',
				'options'      => array(
					''      => esc_html__( 'Default', 'marity-core' ),
					'right' => esc_html__( 'Extend Grid Right', 'marity-core' ),
					'left'  => esc_html__( 'Extend Grid Left', 'marity-core' ),
				),
				'condition'    => array(
					'qodef_enable_grid_row' => 'grid',
				),
				'prefix_class' => 'qodef-extended-grid qodef-extended-grid--',
			)
		);

		$section->add_control(
			'qodef_grid_row_behavior_disable_below',
			[
				'label'        => esc_html__( 'Grid Row Behavior Disable Below', 'marity-core' ),
				'type'         => \Elementor\Controls_Manager::SELECT,
				'default'      => '',
				'options'      => [
					''     => esc_html__( 'Default', 'marity-core' ),
					'1440' => esc_html__( 'Screen Size 1440', 'marity-core' ),
					'1366' => esc_html__( 'Screen Size 1366', 'marity-core' ),
					'1024' => esc_html__( 'Screen Size 1024', 'marity-core' ),
					'768'  => esc_html__( 'Screen Size 768', 'marity-core' ),
					'680'  => esc_html__( 'Screen Size 680', 'marity-core' ),
					'480'  => esc_html__( 'Screen Size 480', 'marity-core' ),
				],
				'condition'    => [
					'qodef_enable_grid_row' => 'grid',
				],
				'prefix_class' => 'qodef-extended-grid-disabled--',
			]
		);

		$section->end_controls_section();
	}

	public function section_before_render( $widget ) {
		$data     = $widget->get_data();
		$type     = isset( $data['elType'] ) ? $data['elType'] : 'section';
		$settings = $data['settings'];

		if ( 'section' === $type ) {
			if ( isset( $settings['qodef_parallax_type'] ) && 'parallax' === $settings['qodef_parallax_type'] ) {
				$parallax_type  = $widget->get_settings_for_display( 'qodef_parallax_type' );
				$parallax_image = $widget->get_settings_for_display( 'qodef_parallax_image' );

				if ( ! in_array( $data['id'], $this->sections, true ) ) {
					$this->sections[ $data['id'] ][] = array(
						'parallax_type'  => $parallax_type,
						'parallax_image' => $parallax_image,
					);
				}
			}

			if ( isset( $settings['qodef_offset_type'] ) && 'offset' === $settings['qodef_offset_type'] ) {
				$offset_type                = $widget->get_settings_for_display( 'qodef_offset_type' );
				$offset_image               = $widget->get_settings_for_display( 'qodef_offset_image' );
				$offset_parallax            = $widget->get_settings_for_display( 'qodef_offset_parallax' );
				$offset_vertical_anchor     = $widget->get_settings_for_display( 'qodef_offset_vertical_anchor' );
				$offset_vertical_position   = $widget->get_settings_for_display( 'qodef_offset_vertical_position' );
				$offset_horizontal_anchor   = $widget->get_settings_for_display( 'qodef_offset_horizontal_anchor' );
				$offset_horizontal_position = $widget->get_settings_for_display( 'qodef_offset_horizontal_position' );

				if ( ! in_array( $data['id'], $this->sections, true ) ) {
					$this->sections[ $data['id'] ][] = array(
						'offset_type'                => $offset_type,
						'offset_image'               => $offset_image,
						'offset_parallax'            => $offset_parallax,
						'offset_vertical_anchor'     => $offset_vertical_anchor,
						'offset_vertical_position'   => $offset_vertical_position,
						'offset_horizontal_anchor'   => $offset_horizontal_anchor,
						'offset_horizontal_position' => $offset_horizontal_position,
					);
				}
			}

            if ( isset( $settings['qodef_particles_type'] ) && 'particles' === $settings['qodef_particles_type'] ) {
                $particles_type  = $widget->get_settings_for_display( 'qodef_particles_type' );
                $particles_color = $widget->get_settings_for_display( 'qodef_particles_color' );

                if ( ! in_array( $data['id'], $this->sections, true ) ) {
                    $this->sections[ $data['id'] ][] = array(
                        'particles_type'  => $particles_type,
                        'particles_color' => $particles_color,
                    );
                }
            }

            // blop
            if ( isset( $settings['qodef_blop_type'] ) && 'blop' === $settings['qodef_blop_type'] ) {
                $blop_type                = $widget->get_settings_for_display( 'qodef_blop_type' );
                $blop_shape               = $widget->get_settings_for_display( 'qodef_blop_shape' );
                $blop_shape_color         = $widget->get_settings_for_display( 'qodef_blop_shape_color' );
                $blop_vertical_anchor     = $widget->get_settings_for_display( 'qodef_blop_vertical_anchor' );
                $blop_vertical_position   = $widget->get_settings_for_display( 'qodef_blop_vertical_position' );
                $blop_horizontal_anchor   = $widget->get_settings_for_display( 'qodef_blop_horizontal_anchor' );
                $blop_horizontal_position = $widget->get_settings_for_display( 'qodef_blop_horizontal_position' );

                if ( ! in_array( $data['id'], $this->sections, true ) ) {
                    $this->sections[ $data['id'] ][] = array(
                        'blop_type'                => $blop_type,
                        'blop_shape'               => $blop_shape,
                        'blop_shape_color'         => $blop_shape_color,
                        'blop_vertical_anchor'     => $blop_vertical_anchor,
                        'blop_vertical_position'   => $blop_vertical_position,
                        'blop_horizontal_anchor'   => $blop_horizontal_anchor,
                        'blop_horizontal_position' => $blop_horizontal_position,
                    );
                }
            }

            // blop two
            if ( isset( $settings['qodef_blop_two_type'] ) && 'blop' === $settings['qodef_blop_two_type'] ) {
                $blop_two_type                = $widget->get_settings_for_display( 'qodef_blop_two_type' );
                $blop_two_shape               = $widget->get_settings_for_display( 'qodef_blop_two_shape' );
                $blop_two_shape_color         = $widget->get_settings_for_display( 'qodef_blop_two_shape_color' );
                $blop_two_vertical_anchor     = $widget->get_settings_for_display( 'qodef_blop_two_vertical_anchor' );
                $blop_two_vertical_position   = $widget->get_settings_for_display( 'qodef_blop_two_vertical_position' );
                $blop_two_horizontal_anchor   = $widget->get_settings_for_display( 'qodef_blop_two_horizontal_anchor' );
                $blop_two_horizontal_position = $widget->get_settings_for_display( 'qodef_blop_two_horizontal_position' );

                if ( ! in_array( $data['id'], $this->sections, true ) ) {
                    $this->sections[ $data['id'] ][] = array(
                        'blop_two_type'                => $blop_two_type,
                        'blop_two_shape'               => $blop_two_shape,
                        'blop_two_shape_color'         => $blop_two_shape_color,
                        'blop_two_vertical_anchor'     => $blop_two_vertical_anchor,
                        'blop_two_vertical_position'   => $blop_two_vertical_position,
                        'blop_two_horizontal_anchor'   => $blop_two_horizontal_anchor,
                        'blop_two_horizontal_position' => $blop_two_horizontal_position,
                    );
                }
            }
		}
	}

	// column extension
	public function render_background_text_options( $column, $args ) {
		$column->start_controls_section(
			'qodef_background_text_holder',
			array(
				'label' => esc_html__( 'Marity Core Background Text', 'marity-core' ),
				'tab'   => \Elementor\Controls_Manager::TAB_ADVANCED,
			)
		);

		$column->add_control(
			'qodef_background_text_enable',
			array(
				'label'       => esc_html__( 'Enable Background Text', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'no',
				'options'     => array(
					'no'  => esc_html__( 'No', 'marity-core' ),
					'yes' => esc_html__( 'Yes', 'marity-core' ),
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text',
			array(
				'label'       => esc_html__( 'Text', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_color',
			array(
				'label'       => esc_html__( 'Text Color', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_size',
			array(
				'label'       => esc_html__( 'Text Size (px)', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_size_1440',
			array(
				'label'       => esc_html__( 'Text Size - between 1440 and 1367 (px)', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_size_1366',
			array(
				'label'       => esc_html__( 'Text Size - between 1366 and 1025 (px)', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_size_1024',
			array(
				'label'       => esc_html__( 'Text Size - below 1024 (px)', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_offset',
			array(
				'label'       => esc_html__( 'Vertical Offset (px)', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_offset_1440',
			array(
				'label'       => esc_html__( 'Vertical Offset - between 1440 and 1367 (px)', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_offset_1366',
			array(
				'label'       => esc_html__( 'Vertical Offset - between 1366 and 1025 (px)', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_offset_1024',
			array(
				'label'       => esc_html__( 'Vertical Offset - below 1024 (px)', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_horizontal_align',
			array(
				'label'       => esc_html__( 'Horizontal Align', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'flex-start',
				'options'     => array(
					'flex-start' => esc_html__( 'Left', 'marity-core' ),
					'center'     => esc_html__( 'Center', 'marity-core' ),
					'flex-end'   => esc_html__( 'Right', 'marity-core' ),
				),
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->add_control(
			'qodef_background_text_vertical_align',
			array(
				'label'       => esc_html__( 'Vertical Align', 'marity-core' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'flex-start',
				'options'     => array(
					'flex-start' => esc_html__( 'Top', 'marity-core' ),
					'center'     => esc_html__( 'Middle', 'marity-core' ),
					'flex-end'   => esc_html__( 'Bottom', 'marity-core' ),
				),
				'condition'   => array(
					'qodef_background_text_enable' => 'yes',
				),
				'render_type' => 'template',
			)
		);

		$column->end_controls_section();
	}

	public function column_before_render( $widget ) {
		$data     = $widget->get_data();
		$type     = isset( $data['elType'] ) ? $data['elType'] : 'column';
		$settings = $data['settings'];

		if ( 'column' === $type ) {
			if ( isset( $settings['qodef_background_text_enable'] ) && 'yes' === $settings['qodef_background_text_enable'] ) {
				$background_text                      = $widget->get_settings_for_display( 'qodef_background_text' );
				$background_text_color                = $widget->get_settings_for_display( 'qodef_background_text_color' );
				$background_text_size                 = $widget->get_settings_for_display( 'qodef_background_text_size' );
				$background_text_size_1440            = $widget->get_settings_for_display( 'qodef_background_text_size_1440' );
				$background_text_size_1366            = $widget->get_settings_for_display( 'qodef_background_text_size_1366' );
				$background_text_size_1024            = $widget->get_settings_for_display( 'qodef_background_text_size_1024' );
				$background_text_vertical_offset      = $widget->get_settings_for_display( 'qodef_background_text_vertical_offset' );
				$background_text_vertical_offset_1440 = $widget->get_settings_for_display( 'qodef_background_text_vertical_offset_1440' );
				$background_text_vertical_offset_1366 = $widget->get_settings_for_display( 'qodef_background_text_vertical_offset_1366' );
				$background_text_vertical_offset_1024 = $widget->get_settings_for_display( 'qodef_background_text_vertical_offset_1024' );
				$background_text_horizontal_align     = $widget->get_settings_for_display( 'qodef_background_text_horizontal_align' );
				$background_text_vertical_align       = $widget->get_settings_for_display( 'qodef_background_text_vertical_align' );

				if ( ! in_array( $data['id'], $this->columns, true ) ) {
					$this->columns[ $data['id'] ] = array(
						$background_text,
						$background_text_color,
						$background_text_size,
						$background_text_size_1440,
						$background_text_size_1366,
						$background_text_size_1024,
						$background_text_vertical_offset,
						$background_text_vertical_offset_1440,
						$background_text_vertical_offset_1366,
						$background_text_vertical_offset_1024,
						$background_text_horizontal_align,
						$background_text_vertical_align,
					);
				}

				$widget->add_render_attribute( '_wrapper', 'class', 'qodef-background-text' );
			}
		}
	}

	// common stuff
	public function enqueue_styles() {
		wp_enqueue_style( 'marity-core-elementor', MARITY_CORE_PLUGINS_URL_PATH . '/elementor/assets/css/elementor.min.css' );
	}

	public function enqueue_scripts() {
		$elementor_elements_caching = get_option( 'elementor_experiment-e_element_cache' );

		if ( 'inactive' !== $elementor_elements_caching ) {
			if ( 0 === count( $this->sections ) ) {
				$this->sections = get_post_meta( get_the_ID(), 'qodef_elementor_section_data_meta', true );
			} else {
				update_post_meta( get_the_ID(), 'qodef_elementor_section_data_meta', $this->sections );
			}

			if ( 0 === count( $this->columns ) ) {
				$this->columns = get_post_meta( get_the_ID(), 'qodef_elementor_column_data_meta', true );
			} else {
				update_post_meta( get_the_ID(), 'qodef_elementor_column_data_meta', $this->columns );
			}
		}

		wp_enqueue_script( 'marity-core-elementor', MARITY_CORE_PLUGINS_URL_PATH . '/elementor/assets/js/elementor.min.js', array( 'jquery', 'elementor-frontend' ) );

		$elementor_global_vars = array(
			'elementorSectionHandler' => $this->sections,
			'elementorColumnHandler'  => $this->columns,
		);

		wp_localize_script(
			'marity-core-elementor',
			'qodefElementorGlobal',
			array(
				'vars' => $elementor_global_vars,
			)
		);
	}
}

if ( ! function_exists( 'marity_core_init_elementor_section_handler' ) ) {
	/**
	 * Function that initialize main page builder handler
	 */
	function marity_core_init_elementor_section_handler() {
		MarityCore_Elementor_Section_Handler::get_instance();
	}

	add_action( 'init', 'marity_core_init_elementor_section_handler', 1 );
}
