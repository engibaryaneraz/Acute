<?php if ( has_post_thumbnail() ) { ?>
	<div class="qodef-e-media-image">
		<?php the_post_thumbnail( $image_dimension['size'] ); ?>
        <?php marity_core_render_svg_icon( 'blur-filter' );?>
    </div>
<?php } ?>
