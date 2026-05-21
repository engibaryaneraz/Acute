<?php if ( ! empty( $info_text ) ) { ?>
	<a class="qodef-m-text" itemprop="url" href="<?php echo esc_url( $link_text ); ?>" target="<?php echo esc_attr( $link_target ); ?>" <?php qode_framework_inline_style( $text_styles ); ?>>
        <?php echo qode_framework_wp_kses_html( 'content', $info_text ); ?>
    </a>
<?php } ?>
