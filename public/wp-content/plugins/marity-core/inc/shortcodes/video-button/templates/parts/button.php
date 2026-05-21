<?php if ( ! empty( $video_link ) ) { ?>
	<a itemprop="url" class="qodef-m-play qodef-magnific-popup qodef-popup-item" href="<?php echo esc_url( $video_link ); ?>" data-type="iframe">
        <span class="qodef-m-play-holder">
            <?php if ( ! empty( $text ) ) { ?>
                <span class="qodef-e-text" <?php echo qode_framework_get_inline_style( $text_styles ); ?>><?php echo qode_framework_wp_kses_html( 'content', $text ); ?></span>
            <?php } ?>
            <span class="qodef-play-btn-holder">
                <span class="qodef-m-play-inner" <?php echo qode_framework_get_inline_style( $play_button_styles ); ?>>
                    <?php echo marity_core_get_svg_icon( 'play' ); ?>
                </span>
                <?php if ( ! empty( $button_text ) ) { ?>
                    <span class="qodef-m-play-text" <?php echo qode_framework_get_inline_style( $play_button_styles ); ?>><?php echo esc_html( $button_text ) ?></span>
                <?php } ?>
            </span>
        </span>
	</a>
<?php } ?>
