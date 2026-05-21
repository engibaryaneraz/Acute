<?php
$author     = get_post_meta( get_the_ID(), 'qodef_testimonials_author', true );

if ( ! empty( $author ) ) { ?>
	<h6 class="qodef-e-author">
		<span class="qodef-e-author-name"><?php echo esc_html( $author ); ?></span>
	</h6>
<?php } ?>
