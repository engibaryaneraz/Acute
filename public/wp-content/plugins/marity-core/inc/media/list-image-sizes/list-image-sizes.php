<?php

if ( ! function_exists( 'marity_core_add_list_image_sizes' ) ) {
	/**
	 * Function that extended global image size options
	 *
	 * @param array $image_sizes
	 *
	 * @return array
	 */
	function marity_core_add_list_image_sizes( $image_sizes ) {
		$image_sizes[] = array(
			'slug'           => 'marity_core_image_size_square',
			'label'          => esc_html__( 'Square Size', 'marity-core' ),
			'label_simple'   => esc_html__( 'Square', 'marity-core' ),
			'default_crop'   => true,
			'default_width'  => 650,
			'default_height' => 650,
		);

        $image_sizes[] = array(
            'slug'           => 'marity_core_image_size_rectangle',
            'label'          => esc_html__( 'Rectangle Size', 'marity-core' ),
            'label_simple'   => esc_html__( 'Rectangle', 'marity-core' ),
            'default_crop'   => true,
            'default_width'  => 1000,
            'default_height' => 800,
        );

		$image_sizes[] = array(
			'slug'           => 'marity_core_image_size_landscape',
			'label'          => esc_html__( 'Landscape Size', 'marity-core' ),
			'label_simple'   => esc_html__( 'Landscape', 'marity-core' ),
			'default_crop'   => true,
			'default_width'  => 1300,
			'default_height' => 650,
		);

        $image_sizes[] = array(
            'slug'           => 'marity_core_image_size_portrait_small',
            'label'          => esc_html__( 'Portrait Small Size', 'marity-core' ),
            'label_simple'   => esc_html__( 'Portrait Small', 'marity-core' ),
            'default_crop'   => true,
            'default_width'  => 650,
            'default_height' => 1300,
        );

		$image_sizes[] = array(
			'slug'           => 'marity_core_image_size_portrait',
			'label'          => esc_html__( 'Portrait Size', 'marity-core' ),
			'label_simple'   => esc_html__( 'Portrait', 'marity-core' ),
			'default_crop'   => true,
			'default_width'  => 650,
			'default_height' => 1300,
		);

		$image_sizes[] = array(
			'slug'           => 'marity_core_image_size_huge-square',
			'label'          => esc_html__( 'Huge Square Size', 'marity-core' ),
			'label_simple'   => esc_html__( 'Huge Square', 'marity-core' ),
			'default_crop'   => true,
			'default_width'  => 1300,
			'default_height' => 1300,
		);

		return $image_sizes;
	}

	add_filter( 'qode_framework_filter_populate_image_sizes', 'marity_core_add_list_image_sizes' );
}

if ( ! function_exists( 'marity_core_add_pool_masonry_list_image_sizes' ) ) {
	/**
	 * Function that add global masonry image size options
	 *
	 * @param array $options
	 * @param string $type
	 *
	 * @return array
	 */
	function marity_core_add_pool_masonry_list_image_sizes( $options, $type ) {
		if ( 'masonry_image_dimension' === $type ) {
			$options['marity_core_image_size_square']         = esc_html__( 'Square', 'marity-core' );
			$options['marity_core_image_size_rectangle']      = esc_html__( 'Rectangle', 'marity-core' );
			$options['marity_core_image_size_landscape']      = esc_html__( 'Landscape', 'marity-core' );
			$options['marity_core_image_size_portrait_small'] = esc_html__( 'Portrait Small', 'marity-core' );
			$options['marity_core_image_size_portrait']       = esc_html__( 'Portrait', 'marity-core' );
			$options['marity_core_image_size_huge-square']    = esc_html__( 'Huge Square', 'marity-core' );
		}

		return $options;
	}

	add_filter( 'marity_core_filter_select_type_option', 'marity_core_add_pool_masonry_list_image_sizes', 10, 2 );
}

if ( ! function_exists( 'marity_core_get_custom_image_size_class_name' ) ) {
	/**
	 * Function that return custom image size class name
	 *
	 * @param string $image_size
	 *
	 * @return string
	 */
	function marity_core_get_custom_image_size_class_name( $image_size ) {
		return ! empty( $image_size ) ? 'qodef-item--' . str_replace( 'marity_core_image_size_', '', $image_size ) : '';
	}
}

if ( ! function_exists( 'marity_core_get_custom_image_size_meta' ) ) {
	/**
	 * Function that return custom image size meta value
	 *
	 * @param string $type
	 * @param string $name
	 * @param int $post_id
	 *
	 * @return array
	 */
	function marity_core_get_custom_image_size_meta( $type, $name, $post_id ) {
		$image_size_meta = qode_framework_get_option_value( '', $type, $name, '', $post_id );
		$image_size      = ! empty( $image_size_meta ) ? esc_attr( $image_size_meta ) : 'full';

		return array(
			'size'  => $image_size,
			'class' => marity_core_get_custom_image_size_class_name( $image_size ),
		);
	}
}
