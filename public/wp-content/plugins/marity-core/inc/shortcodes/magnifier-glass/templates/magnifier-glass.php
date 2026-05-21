<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
    <?php if ( ! empty( $stage_image ) ) : ?>
        <?php
            $lens_styles = array();
            $lens_image = $lens_image ? $lens_image : $stage_image;
            $lens_styles = 'background-image: url(' . esc_url( wp_get_attachment_image_url( $lens_image, 'full' ) ) . ')';
        ?>
        <div class="qodef-m-stage-image">
            <?php echo wp_get_attachment_image( $stage_image, 'full' ); ?>
            <span class="qodef-m-lens" <?php qode_framework_inline_style( $lens_styles ); ?>>
                <?php echo marity_core_get_svg_icon('clip-morph-shape-4');?>
            </span>
        </div>
    <?php endif; ?>

    <div class="qodef-m-stage-content">
        <div class="qodef-m-stage-top">
            <div class="qodef-m-stage-top-content">
                <?php if ( ! empty( $top_title ) ) : ?>
                    <h1 itemprop="name" class="qodef-e-title entry-title"><?php echo qode_framework_wp_kses_html( 'content', $top_title ); ?></h1>
                <?php endif; ?>
                <?php if ( ! empty( $text ) ) : ?>
                    <p class="qodef-e-text"><?php echo esc_html( $text ); ?></p>
                <?php endif; ?>
            </div>

            <div class="qodef-m-scroll-holder">
                <span class="qodef-scroll-down-text">
                    <?php esc_html_e('Scroll Down', 'marity-core') ?>
                    <span class="qodef-scroll-indicator"></span>
                </span>
            </div>
        </div>

        <div class="qodef-m-stage-bottom">
            <div class="qodef-m-stage-bottom-content">
                <div class="qodef-m-stage-bottom-first">
                    <?php if ( ! empty( $bottom_title ) ) : ?>
                        <h1 itemprop="name" class="qodef-e-title entry-title"><?php echo qode_framework_wp_kses_html( 'content', $bottom_title ); ?></h1>
                    <?php endif; ?>

                    <?php
                    $button_params = array(
                        'button_layout' => 'outlined',
                        'button_text'   => $bottom_button_text,
                        'button_link'   => $bottom_button_link,
                        'button_target' => $bottom_button_target,
                    );

                    if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                        <div class="qodef-m-button">
                            <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                        </div>
                    <?php } ?>
                </div>
                <div class="qodef-m-stage-bottom-second">
                    <?php if ( ! empty( $bottom_text ) ) : ?>
                        <p class="qodef-e-text"><?php echo esc_html( $bottom_text ); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

</div>
