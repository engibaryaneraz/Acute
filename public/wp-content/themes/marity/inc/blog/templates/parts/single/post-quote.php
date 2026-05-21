<article <?php post_class( 'qodef-blog-item qodef-e' ); ?>>
	<div class="qodef-e-inner">
		<?php
		// Include post format part
		marity_template_part( 'blog', 'templates/parts/post-format/quote' );
		?>
		<div class="qodef-e-content">
			<div class="qodef-e-info qodef-info--top">
				<?php
				// Include post category info
				marity_template_part( 'blog', 'templates/parts/post-info/categories' );
				?>
			</div>
			<div class="qodef-e-text">
                <?php
                // Include post title
                marity_template_part( 'blog', 'templates/parts/post-info/title' );
                ?>
                <div class="qodef-e-about-info">
                    <?php
                    // Include post date info
                    marity_template_part( 'blog', 'templates/parts/post-info/author' );

                    // Include post date info
                    marity_template_part( 'blog', 'templates/parts/post-info/date' );
                    ?>
                </div>
				<?php
				// Include post content
				the_content();

				// Hook to include additional content after blog single content
				do_action( 'marity_action_after_blog_single_content' );
				?>
			</div>
            <div class="qodef-e-bottom-holder">
                <div class="qodef-e-left qodef-e-info">
                    <?php
                    // Include post tags info
                    marity_template_part( 'blog', 'templates/parts/post-info/tags' );
                    ?>
                </div>
                <div class="qodef-e-right qodef-e-info">
                    <?php
                    // Include post tags info
                    marity_template_part( 'blog', 'templates/parts/post-info/social-share' );
                    ?>
                </div>
            </div>
		</div>
	</div>
</article>
