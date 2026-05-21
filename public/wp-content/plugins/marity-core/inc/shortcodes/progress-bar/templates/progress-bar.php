<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_style( $box_styles ); ?> <?php qode_framework_inline_attrs( $data_attrs ); ?>>
	<div class="qodef-m-inner">
        <?php if ( ! empty( $supertitle ) && 'hidden' === $percentage_type ) { ?>
            <<?php echo marity_core_escape_title_tag( $supertitle_tag ); ?> class="qodef-m-supertitle" <?php qode_framework_inline_style( $supertitle_styles ); ?>><?php echo qode_framework_wp_kses_html( 'content', $supertitle ); ?></<?php echo marity_core_escape_title_tag( $supertitle_tag ); ?>>
        <?php } ?>
		<div class="qodef-m-canvas">
			<?php
			if ( 'custom' === $layout && ! empty( $custom_shape ) ) {
				echo qode_framework_wp_kses_html( 'html', rawurldecode( base64_decode( $custom_shape ) ) );
			}
			?>
		</div>
		<?php if ( ! empty( $title ) ) { ?>
			<<?php echo marity_core_escape_title_tag( $title_tag ); ?> class="qodef-m-title" <?php qode_framework_inline_style( $title_styles ); ?>><?php echo qode_framework_wp_kses_html( 'content', $title ); ?></<?php echo marity_core_escape_title_tag( $title_tag ); ?>>
		<?php } ?>
	</div>
</div>
