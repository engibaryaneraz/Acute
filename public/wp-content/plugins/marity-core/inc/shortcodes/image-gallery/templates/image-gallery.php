<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
    <div class="qodef-content-full-width">
        <div class="qodef-top-info-holder" <?php qode_framework_inline_style( $top_info_styles ); ?>>
            <div class="qodef-e-supertitle-holder">
                <?php if ( ! empty( $slider_supertitle ) ) { ?>
                    <h6 class="qodef-e-supertitle"><?php echo esc_html( $slider_supertitle ); ?></h6>
                <?php } ?>
            </div>
            <span class="qodef-navigation-line"></span>
            <div class="qodef-e-title-holder">
                <?php if ( ! empty( $slider_title ) ) { ?>
                    <h2 itemprop="name" class="qodef-e-title entry-title" <?php qode_framework_inline_style( $this_shortcode->get_slider_title_styles( $params ) ); ?>><?php echo esc_html( $slider_title ); ?></h2>
                <?php } ?>
            </div>
        </div>
    </div>
	<div class="qodef-grid-inner">
		<?php
		// include global masonry template from theme
		marity_core_theme_template_part( 'masonry', 'templates/sizer-gutter', '', $params['behavior'] );

		// include items
		if ( ! empty( $images ) ) {
			foreach ( $images as $image ) {

				// override image size w/ attachment meta value if masonry fixed - begin
				if ( 'fixed' === $masonry_images_proportion ) {
					$image_size_meta = marity_core_get_custom_image_size_meta( 'attachment', 'qodef_image_gallery_masonry_size', $image['image_id'] );

					$image['image_size']   = $image_size_meta['size'];
					$image['item_classes'] = $item_classes . ' ' . $image_size_meta['class'];
				}
				// override image size w/ attachment meta value if masonry fixed - end

				marity_core_template_part( 'shortcodes/image-gallery', 'templates/parts/image', '', array_merge( $params, $image ) );
			}
		}
		?>
	</div>
</div>
