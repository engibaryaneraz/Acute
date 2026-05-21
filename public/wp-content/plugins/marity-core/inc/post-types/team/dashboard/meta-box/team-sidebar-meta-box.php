<?php

if ( ! function_exists( 'marity_core_add_team_single_sidebar_meta_boxes' ) ) {
	/**
	 * Function that add sidebar meta boxes for team single module
	 */
	function marity_core_add_team_single_sidebar_meta_boxes( $page, $has_single ) {

		if ( $page && $has_single ) {
			$section = $page->add_section_element(
				array(
					'name'  => 'qodef_team_sidebar_section',
					'title' => esc_html__( 'Sidebar Settings', 'marity-core' ),
				)
			);

			$section->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_team_single_sidebar_layout',
					'title'         => esc_html__( 'Sidebar Layout', 'marity-core' ),
					'description'   => esc_html__( 'Choose default sidebar layout for team singles', 'marity-core' ),
					'default_value' => '',
					'options'       => marity_core_get_select_type_options_pool( 'sidebar_layouts' ),
				)
			);

			$custom_sidebars = marity_core_get_custom_sidebars();
			if ( ! empty( $custom_sidebars ) && count( $custom_sidebars ) > 1 ) {
				$section->add_field_element(
					array(
						'field_type'  => 'select',
						'name'        => 'qodef_team_single_custom_sidebar',
						'title'       => esc_html__( 'Custom Sidebar', 'marity-core' ),
						'description' => esc_html__( 'Choose a custom sidebar to display on team singles', 'marity-core' ),
						'options'     => $custom_sidebars,
					)
				);
			}

			$section->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_team_single_sidebar_grid_gutter',
					'title'       => esc_html__( 'Set Grid Gutter', 'marity-core' ),
					'description' => esc_html__( 'Choose grid gutter size to set space between content and sidebar', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'items_space' ),
				)
			);
		}
	}

	add_action( 'marity_core_action_after_team_meta_box_map', 'marity_core_add_team_single_sidebar_meta_boxes', 10, 2 );
}
