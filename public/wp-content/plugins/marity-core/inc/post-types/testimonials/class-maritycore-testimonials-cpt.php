<?php

if ( ! function_exists( 'marity_core_register_testimonials_for_meta_options' ) ) {
	/**
	 * Function that add custom post type into global meta box allowed items array for saving meta box options
	 *
	 * @param array $post_types
	 *
	 * @return array
	 */
	function marity_core_register_testimonials_for_meta_options( $post_types ) {
		$post_types[] = 'testimonials';

		return $post_types;
	}

	add_filter( 'qode_framework_filter_meta_box_save', 'marity_core_register_testimonials_for_meta_options' );
	add_filter( 'qode_framework_filter_meta_box_remove', 'marity_core_register_testimonials_for_meta_options' );
}

if ( ! function_exists( 'marity_core_add_testimonials_custom_post_type' ) ) {
	/**
	 * Function that adds testimonials custom post type
	 *
	 * @param array $cpts
	 *
	 * @return array
	 */
	function marity_core_add_testimonials_custom_post_type( $cpts ) {
		$cpts[] = 'MarityCore_Testimonials_CPT';

		return $cpts;
	}

	add_filter( 'marity_core_filter_register_custom_post_types', 'marity_core_add_testimonials_custom_post_type' );
}

if ( class_exists( 'QodeFrameworkCustomPostType' ) ) {
	class MarityCore_Testimonials_CPT extends QodeFrameworkCustomPostType {

		public function map_post_type() {
			$name = esc_html__( 'Testimonials', 'marity-core' );
			$this->set_base( 'testimonials' );
			$this->set_menu_position( 10 );
			$this->set_menu_icon( 'dashicons-format-status' );
			$this->set_slug( 'testimonials' );
			$this->set_name( $name );
			$this->set_path( MARITY_CORE_CPT_PATH . '/testimonials' );
			$this->set_labels(
				array(
					'name'          => esc_html__( 'Marity Testimonials', 'marity-core' ),
					'singular_name' => esc_html__( 'Testimonial', 'marity-core' ),
					'add_item'      => esc_html__( 'New Testimonial', 'marity-core' ),
					'add_new_item'  => esc_html__( 'Add New Testimonial', 'marity-core' ),
					'edit_item'     => esc_html__( 'Edit Testimonial', 'marity-core' ),
				)
			);
			$this->set_public( false );
			$this->set_archive( false );
			$this->set_supports(
				array(
					'title',
					'thumbnail',
				)
			);
			$this->add_post_taxonomy(
				array(
					'base'          => 'testimonials-category',
					'slug'          => 'testimonials-category',
					'singular_name' => esc_html__( 'Category', 'marity-core' ),
					'plural_name'   => esc_html__( 'Categories', 'marity-core' ),
				)
			);
		}
	}
}
