<div <?php qode_framework_class_attribute( $holder_classes ); ?> <?php qode_framework_inline_attr( $slider_attr, 'data-options' ); ?>>
    <?php
    // Include top info
    marity_core_template_part( 'blog/shortcodes/blog-list', 'templates/top-info', '', $params );
    ?>
	<div class="swiper-wrapper">
		<?php
		// Include items
		marity_core_template_part( 'blog/shortcodes/blog-list', 'templates/loop', '', $params );
		?>
	</div>
	<?php marity_core_template_part( 'content', 'templates/swiper-nav', '', $params ); ?>
	<?php marity_core_template_part( 'content', 'templates/swiper-pag', '', $params ); ?>
</div>
