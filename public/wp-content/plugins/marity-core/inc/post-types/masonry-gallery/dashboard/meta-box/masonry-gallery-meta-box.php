<?php

if ( ! function_exists( 'marity_core_add_masonry_gallery_meta_box' ) ) {
	/**
	 * Function that adds fields for masonry gallery
	 */
	function marity_core_add_masonry_gallery_meta_box() {
		$qode_framework = qode_framework_get_framework_root();

		$page = $qode_framework->add_options_page(
			array(
				'scope' => array( 'masonry-gallery' ),
				'type'  => 'meta',
				'slug'  => 'masonry-gallery',
				'title' => esc_html__( 'Masonry Gallery Parameters', 'marity-core' ),
			)
		);

		if ( $page ) {

			$page->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_masonry_gallery_item_layout',
					'title'         => esc_html__( 'Item Layout', 'marity-core' ),
					'description'   => esc_html__( 'Choose default layout for masonry gallery item', 'marity-core' ),
					'options'       => array(
						'standard' => esc_html__( 'Standard', 'marity-core' ),
						'simple'   => esc_html__( 'Simple', 'marity-core' ),
						'textual'  => esc_html__( 'Textual', 'marity-core' ),
					),
					'default_value' => 'standard',
				)
			);

			$page->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_masonry_gallery_item_dimension',
					'title'       => esc_html__( 'Masonry Item Dimension', 'marity-core' ),
					'description' => esc_html__( 'Choose an item dimension layout "masonry behavior" for masonry gallery list.', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'masonry_image_dimension' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'select',
					'name'       => 'qodef_masonry_gallery_item_title_tag',
					'title'      => esc_html__( 'Title Tag', 'marity-core' ),
					'options'    => marity_core_get_select_type_options_pool( 'title_tag' ),
					'dependency' => array(
						'hide' => array(
							'qodef_masonry_gallery_item_layout' => array(
								'values'        => array( 'simple' ),
								'default_value' => 'standard',
							),
						),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'textarea',
					'name'       => 'qodef_masonry_gallery_item_text',
					'title'      => esc_html__( 'Text', 'marity-core' ),
					'dependency' => array(
						'show' => array(
							'qodef_masonry_gallery_item_layout' => array(
								'values'        => array( 'textual' ),
								'default_value' => 'standard',
							),
						),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'select',
					'name'       => 'qodef_masonry_gallery_item_text_tag',
					'title'      => esc_html__( 'Text Tag', 'marity-core' ),
					'options'    => marity_core_get_select_type_options_pool( 'title_tag' ),
					'dependency' => array(
						'show' => array(
							'qodef_masonry_gallery_item_layout' => array(
								'values'        => array( 'textual' ),
								'default_value' => 'standard',
							),
						),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_masonry_gallery_item_button_label',
					'title'      => esc_html__( 'Button Label', 'marity-core' ),
					'dependency' => array(
						'show' => array(
							'qodef_masonry_gallery_item_layout' => array(
								'values'        => array( 'textual' ),
								'default_value' => 'standard',
							),
						),
					),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'text',
					'name'       => 'qodef_masonry_gallery_item_link',
					'title'      => esc_html__( 'Link', 'marity-core' ),
				)
			);

			$page->add_field_element(
				array(
					'field_type' => 'select',
					'name'       => 'qodef_masonry_gallery_item_link_target',
					'title'      => esc_html__( 'Target', 'marity-core' ),
					'options'    => marity_core_get_select_type_options_pool( 'link_target', false ),
				)
			);

			// Hook to include additional options after module options
			do_action( 'marity_core_action_after_masonry_gallery_meta_box_map', $page );
		}
	}

	add_action( 'marity_core_action_default_meta_boxes_init', 'marity_core_add_masonry_gallery_meta_box' );
}
