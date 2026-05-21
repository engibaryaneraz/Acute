<?php
// Hook to include additional content before portfolio single item
do_action( 'marity_core_action_before_portfolio_single_item' );
?>
	<article <?php post_class( 'qodef-portfolio-single-item qodef-variations--small qodef-e' ); ?>>
		<div class="qodef-e-inner">
			<div class="qodef-e-content qodef-grid qodef-layout--template <?php echo marity_core_get_grid_gutter_classes(); ?>">
				<div class="qodef-grid-inner">
					<div class="qodef-grid-item qodef-col--8 qodef-col--content">
						<div class="qodef-media qodef-swiper-container qodef--slider">
							<div class="swiper-wrapper">
								<?php marity_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/media', 'slider' ); ?>
							</div>
							<?php marity_core_template_part( 'content', 'templates/swiper-nav', '', array( 'slider_navigation' => 'yes' ) ); ?>
						</div>
					</div>
                    <div class="qodef-grid-item qodef-col--4 qodef-col--sidebar">
                        <?php marity_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/title', 'small' ); ?>
                        <?php marity_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/content' ); ?>
                        <div class="qodef-e-description-holder">
                            <?php marity_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/description' ); ?>
                        </div>
                        <div class="qodef-additional-info">
                            <?php marity_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/custom-fields' ); ?>
                            <?php marity_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/date' ); ?>
                            <?php marity_core_template_part( 'post-types/portfolio', 'templates/parts/post-info/categories' ); ?>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</article>
<?php
// Hook to include additional content after portfolio single item
do_action( 'marity_core_action_after_portfolio_single_item' );
?>
