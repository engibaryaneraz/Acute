<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_attr( $slider_attr, 'data-options' ); ?>>
    <?php if ( ! empty( $show_top_info ) && 'yes' === $show_top_info ) : ?>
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
    <?php endif; ?>
        <div class="swiper-wrapper qodef-process-info-tabs-holder">
            <?php $i = 1; ?>
            <?php foreach ( $items as $item ) { ?>
                <?php
                    $item['process_items_title_tag']      = $process_items_title_tag;
                    $item['process_items_supertitle_tag'] = $process_items_supertitle_tag;
                ?>
                <div class="<?php echo esc_attr( $item_classes ); ?>">
                    <div class="qodef-process-info-tabs-item" <?php qode_framework_inline_style( $this_shortcode->get_box_styles( $item ) ); ?>>
                        <?php if ( ! empty( $show_morph_shape ) && 'yes' === $show_morph_shape ) : ?>
                            <div id="<?php echo 'qodef-svg-morph-' . mt_rand(10, 10000) ?>" <?php qode_framework_class_attribute( $this_shortcode->get_morph_holder_classes( $item ) ); ?> <?php qode_framework_inline_style( $this_shortcode->get_morph_holder_styles( $item ) ); ?>>
                                <?php echo qode_framework_wp_kses_html( 'svg', $this_shortcode->generate_morph_shape( $item ) ); ?>
                            </div>
                        <?php endif; ?>
                        <div class="qodef-process-info-tabs-content">
                            <?php if ( ! empty( $count_elements ) && 'yes' === $count_elements ) { ?>
                                <span class="qodef-e-count"><?php echo esc_html( sprintf("%02d", $i) ); ?></span>
                            <?php } ?>
                            <?php marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/supertitle', '', $item ); ?>
                            <?php marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/title', '', $item ); ?>
                            <?php
                            if ( ! empty( $appearance ) && 'morph' === $appearance ) {
                                marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/text', '', $item );
                            }
                            ?>
                        </div>
                        <div class="qodef-process-info-tabs-content-bottom">
                            <?php
                            if ( ! empty( $appearance ) && ( 'glossy' === $appearance || 'transparent' === $appearance ) ) {
                                marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/text', '', $item );
                            }
                            ?>
                            <?php marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/button-outlined', '', $item ); ?>
                        </div>
                    </div>
                </div>
                <?php
                $i ++;
            }
            ?>
        </div>
        <?php marity_core_template_part( 'content', 'templates/swiper-pag', '', $params ); ?>
</div>
