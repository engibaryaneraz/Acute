<div class="qodef-frame-slider">
    <div class="qodef-frame-slider-one-outer">
        <div class="qodef-frame-slider-holder-one swiper-container-horizontal swiper-horizontal">
            <div class="qodef-frame-slider-image">
                <img src="<?php echo esc_url( MARITY_CORE_SHORTCODES_URL_PATH . '/frame-slider/assets/img/frame-slider-one.png' ); ?>" alt="<?php esc_attr_e( 'Frame slider tablet', 'marity-core' ); ?>">
                <div class="qodef-m-items">
                    <div class="qodef-m-swiper">
                        <div class="swiper-wrapper">
                            <?php
                            foreach ( $items as $item ) :
                                $image_alt = get_post_meta( $item['item_large_image'], '_wp_attachment_image_alt', true ); ?>

                                <div class="qodef-m-item swiper-slide">
                                    <?php if ( ! empty( $item['item_large_image_link'] ) ) : ?>
                                    <a class="qodef-m-item-link" href="<?php echo esc_url( $item['item_large_image_link'] ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                                        <?php endif; ?>
                                        <?php echo wp_get_attachment_image( $item['item_large_image'], 'full' ); ?>
                                        <?php if ( ! empty( $item['item_large_image_link'] ) ) : ?>
                                    </a>
                                <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div><!-- .swiper-wrapper -->
                    </div><!-- .qodef-m-swiper -->
                </div><!-- .qodef-m-items -->
            </div>
        </div>
    </div>

    <div class="qodef-frame-slider-two-outer">
        <div class="qodef-frame-slider-holder-two swiper-container-horizontal swiper-horizontal">
            <div class="qodef-frame-slider-image">
                <img src="<?php echo esc_url( MARITY_CORE_SHORTCODES_URL_PATH . '/frame-slider/assets/img/frame-slider-two.png' ); ?>" alt="<?php esc_attr_e( 'Frame slider phone', 'marity-core' ); ?>">
                <div class="qodef-m-items">
                    <div class="qodef-m-swiper">
                        <div class="swiper-wrapper">
                            <?php
                            foreach ( $items as $item ) :
                                $image_alt = get_post_meta( $item['item_small_image'], '_wp_attachment_image_alt', true ); ?>

                                <div class="qodef-m-item swiper-slide">
                                    <?php if ( ! empty( $item['item_small_image_link'] ) ) : ?>
                                    <a class="qodef-m-item-link" href="<?php echo esc_url( $item['item_small_image_link'] ); ?>" target="<?php echo esc_attr( $link_target ); ?>">
                                        <?php endif; ?>
                                        <?php echo wp_get_attachment_image( $item['item_small_image'], 'full' ); ?>
                                        <?php if ( ! empty( $item['item_small_image_link'] ) ) : ?>
                                    </a>
                                <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div><!-- .swiper-wrapper -->
                    </div><!-- .qodef-m-swiper -->
                </div><!-- .qodef-m-items -->
            </div>
        </div>
    </div>
</div>