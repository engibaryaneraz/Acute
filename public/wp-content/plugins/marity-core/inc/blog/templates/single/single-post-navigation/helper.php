<?php

if ( ! function_exists( 'marity_core_include_blog_single_post_navigation_template' ) ) {
	/**
	 * Function which includes additional module on single posts page
	 */
	function marity_core_include_blog_single_post_navigation_template() {
		if ( is_single() ) {
			include_once MARITY_CORE_INC_PATH . '/blog/templates/single/single-post-navigation/templates/single-post-navigation.php';
		}
	}

	add_action( 'marity_action_after_blog_post_item', 'marity_core_include_blog_single_post_navigation_template', 10 ); // permission 20 is set to define template position
}
