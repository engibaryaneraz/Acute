<?php

if ( ! function_exists( 'marity_core_add_post_category_options' ) ) {
	/**
	 * Function that add global taxonomy options for current module
	 */
	function marity_core_add_post_category_options() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope' => array( 'category' ),
				'type'  => 'taxonomy',
				'slug'  => 'category',
			)
		);

		if ( $page ) {
			$page->add_field_element(
				array(
					'field_type'  => 'color',
					'name'        => 'qodef_post_category_color',
					'title'       => esc_html__( 'Background Color', 'marity-core' ),
					'description' => esc_html__( 'Choose background color for categories', 'marity-core' ),
				)
			);
		}
	}

	add_action( 'marity_core_action_register_cpt_tax_fields', 'marity_core_add_post_category_options' );
}
