<?php

if ( ! function_exists( 'marity_core_add_portfolio_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function marity_core_add_portfolio_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope'       => MARITY_CORE_OPTIONS_NAME,
				'type'        => 'admin',
				'slug'        => 'portfolio-item',
				'layout'      => 'tabbed',
				'icon'        => 'fa fa-cog',
				'title'       => esc_html__( 'Portfolio', 'marity-core' ),
				'description' => esc_html__( 'Global settings related to portfolio', 'marity-core' ),
			)
		);

		if ( $page ) {
			$archive_tab = $page->add_tab_element(
				array(
					'name'        => 'tab-archive',
					'icon'        => 'fa fa-cog',
					'title'       => esc_html__( 'Portfolio List', 'marity-core' ),
					'description' => esc_html__( 'Settings related to portfolio archive pages', 'marity-core' ),
				)
			);

			// Hook to include additional options after archive module options
			do_action( 'marity_core_action_after_portfolio_options_archive', $archive_tab );

			$single_tab = $page->add_tab_element(
				array(
					'name'        => 'tab-single',
					'icon'        => 'fa fa-cog',
					'title'       => esc_html__( 'Portfolio Single', 'marity-core' ),
					'description' => esc_html__( 'Settings related to portfolio single pages', 'marity-core' ),
				)
			);
			$single_tab->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_portfolio_single_layout',
					'title'         => esc_html__( 'Single Layout', 'marity-core' ),
					'description'   => esc_html__( 'Choose default layout for portfolio single', 'marity-core' ),
					'default_value' => apply_filters( 'marity_core_filter_portfolio_single_layout_default_value', '' ),
					'options'       => apply_filters( 'marity_core_filter_portfolio_single_layout_options', array() ),
				)
			);

			$single_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_portfolio_single_title_tag',
					'title'       => esc_html__( 'Title Tag', 'marity-core' ),
					'description' => esc_html__( 'Choose title tag for portfolio item on portfolio single page', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'title_tag' ),
				)
			);

			$single_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_portfolio_single_small_variations_title_tag',
					'title'       => esc_html__( 'Title Tag - Small Layouts', 'marity-core' ),
					'description' => esc_html__( 'Choose title tag for portfolio item small layouts on portfolio single page', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'title_tag' ),
				)
			);

			// Hook to include additional options after single module options
			do_action( 'marity_core_action_after_portfolio_options_single', $single_tab );

			// Hook to include additional options after module options
			do_action( 'marity_core_action_after_portfolio_options_map', $page );
		}
	}

	add_action( 'marity_core_action_default_options_init', 'marity_core_add_portfolio_options', marity_core_get_admin_options_map_position( 'portfolio' ) );
}
