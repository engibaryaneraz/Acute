<?php

if ( ! function_exists( 'marity_core_add_blog_social_share_options' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function marity_core_add_blog_social_share_options( $cpt_tab ) {

		if ( $cpt_tab ) {
			$cpt_tab->add_field_element(
				array(
					'field_type'    => 'yesno',
					'name'          => 'qodef_blog_enable_social_share',
					'title'         => esc_html__( 'Enable Social Share For Blog', 'marity-core' ),
					'description'   => esc_html__( 'Enable this option to display social share sections on Blog singles and certain lists by default', 'marity-core' ),
					'default_value' => 'yes',
				)
			);
		}
	}

	add_action( 'marity_core_action_after_social_share_cpt_options_map', 'marity_core_add_blog_social_share_options' );
}
