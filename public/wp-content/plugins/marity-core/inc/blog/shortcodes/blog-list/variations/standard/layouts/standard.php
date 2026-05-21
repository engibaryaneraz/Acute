<article <?php post_class( $item_classes ); ?>>
	<div class="qodef-e-inner">
		<?php
		// Include post media
		marity_core_template_part( 'blog/shortcodes/blog-list', 'templates/post-info/media', '', $params );
		?>
		<div class="qodef-e-content">
			<div class="qodef-e-top-holder">
				<div class="qodef-e-info">
					<?php
					// Include post category info
					marity_core_theme_template_part( 'blog', 'templates/parts/post-info/categories' );
					?>
				</div>
			</div>
			<div class="qodef-e-text">
				<?php
				// Include post title
				marity_core_template_part( 'blog/shortcodes/blog-list', 'templates/post-info/title', '', $params );
				?>
                <div class="qodef-e-about-info">
                    <?php
                        // Include post author info
                        marity_core_theme_template_part( 'blog', 'templates/parts/post-info/author' );

                        // Include post date info
                        marity_core_theme_template_part( 'blog', 'templates/parts/post-info/date' );

                        // Hook to include additional content after blog single content
                        do_action( 'marity_action_after_blog_single_content' );
                    ?>
                </div>
			</div>
		</div>
	</div>
</article>
