<div class="qodef-m-item qodef-e">
	<?php if ( ! empty( $item['item_title'] ) ) { ?>
		<<?php echo marity_core_escape_title_tag( $item['item_title_tag'] ); ?> class="qodef-e-title" <?php qode_framework_inline_style( $this_shortcode->get_title_styles( $item ) ); ?>>
		<?php echo esc_html($item['item_title']); ?>
		</<?php echo marity_core_escape_title_tag( $item['item_title_tag'] ); ?>>
	<?php } ?>
</div>
