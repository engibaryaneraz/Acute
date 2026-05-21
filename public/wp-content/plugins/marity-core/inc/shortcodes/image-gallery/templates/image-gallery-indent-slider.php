<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_attr( $slider_attr, 'data-options' ); ?>>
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
                <div class="qodef-navigation-holder">
                    <?php marity_core_template_part( 'content', 'templates/swiper-nav', '', $params ); ?>
                </div>
            </div>
        </div>
    </div>
    <div class="swiper-wrapper">
        <?php
        // Include items
        if ( ! empty( $images ) ) {
            foreach ( $images as $image ) {
                marity_core_template_part( 'shortcodes/image-gallery', 'templates/parts/image', '', array_merge( $params, $image ) );
            }
        }
        ?>
    </div>
    <?php marity_core_template_part( 'content', 'templates/swiper-pag', '', $params ); ?>
</div>
