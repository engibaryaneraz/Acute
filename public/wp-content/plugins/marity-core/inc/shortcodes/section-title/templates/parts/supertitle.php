<?php if ( ! empty( $supertitle ) && 'yes' === $show_supertitle ) { ?>
	<p class="qodef-m-supertitle" <?php qode_framework_inline_style( $supertitle_styles ); ?>><?php echo esc_html( $supertitle ); ?></p>
    <span class="qodef-e-subtitle-line" <?php qode_framework_inline_style( $supertitle_line_styles ); ?>></span>
<?php } ?>
