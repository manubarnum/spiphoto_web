<?php
/**
 * Title: Archive
 * Slug: spiphoto-fse/template-archive
 * Inserter: no
 * Description: Content of the archive template, in a pattern so that its text can be translated.
 *
 * @package SpiphotoFSE
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained","wideSize":"1200px"},"htmlAttributes":{"id":"main-content"}} -->
<main id="main-content" class="wp-block-group">

	<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"className":"section-header"} -->
	<div class="wp-block-group section-header">
		<!-- wp:query-title {"type":"archive","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"800","fontSize":"clamp(1.75rem,4vw,2.5rem)"}}} /-->
		<!-- wp:term-description {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--source-serif)","fontSize":"1rem","lineHeight":"1.65"},"color":{"text":"var(--sp-text-sec)"},"spacing":{"margin":{"top":"0.75rem"}}}} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"isStackedOnMobile":true,"style":{"spacing":{"blockGap":{"left":"3rem"}}}} -->
	<div class="wp-block-columns">

		<!-- wp:column {"width":"68%"} -->
		<div class="wp-block-column" style="flex-basis:68%">
			<!-- wp:query {"queryId":0,"query":{"perPage":9,"postType":"post","order":"desc","orderBy":"date","inherit":true}} -->
			<div class="wp-block-query">
				<!-- wp:post-template {"layout":{"type":"grid","columnCount":2}} -->
					<!-- wp:group {"className":"post-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"blockGap":"0"}}} -->
					<div class="wp-block-group post-card" style="border-radius:8px">
						<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"8px 8px 0 0"}}} /-->
						<!-- wp:group {"className":"post-card-body","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
						<div class="wp-block-group post-card-body">
							<!-- wp:post-terms {"term":"category","className":"category-badge"} /-->
							<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} /-->
							<!-- wp:post-excerpt {"moreText":"","showMoreOnNewLine":false,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--source-serif)","fontSize":"0.875rem","lineHeight":"1.6"},"spacing":{"margin":{"top":"0.5rem"}}}} /-->
							<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
							<div class="wp-block-group">
								<!-- wp:post-author {"showAvatar":true,"avatarSize":24,"showBio":false,"byline":"","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.75rem","fontWeight":"500"},"color":{"text":"var(--sp-text-sec)"}}} /-->
								<!-- wp:post-date {"format":"j M Y","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.7rem"},"color":{"text":"var(--sp-text-muted)"}}} /-->
							</div>
							<!-- /wp:group -->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				<!-- /wp:post-template -->

				<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"2.5rem"}}}} -->
					<!-- wp:query-pagination-previous {"label":"<?php echo \SpiphotoFSE\json_attr( __( '← Previous', 'spiphoto-fse' ) ); ?>"} /-->
					<!-- wp:query-pagination-numbers /-->
					<!-- wp:query-pagination-next {"label":"<?php echo \SpiphotoFSE\json_attr( __( 'Next →', 'spiphoto-fse' ) ); ?>"} /-->
				<!-- /wp:query-pagination -->

				<!-- wp:query-no-results -->
					<!-- wp:paragraph -->
					<p><?php esc_html_e( 'No posts in this category.', 'spiphoto-fse' ); ?></p>
					<!-- /wp:paragraph -->
				<!-- /wp:query-no-results -->
			</div>
			<!-- /wp:query -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"32%","className":"site-sidebar"} -->
		<div class="wp-block-column site-sidebar" style="flex-basis:32%">
			<!-- wp:template-part {"slug":"sidebar","tagName":"div"} /-->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</main>
<!-- /wp:group -->
