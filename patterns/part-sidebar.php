<?php
/**
 * Title: Right column
 * Slug: spiphoto-fse/part-sidebar
 * Inserter: no
 * Description: Content of the sidebar template part, in a pattern so that its text can be translated.
 *
 * @package SpiphotoFSE
 */

?>
<!-- wp:group {"tagName":"aside","ariaLabel":"<?php echo \SpiphotoFSE\json_attr( __( 'Sidebar', 'spiphoto-fse' ) ); ?>","layout":{"type":"default"}} -->
<aside class="wp-block-group" aria-label="<?php echo esc_attr__( 'Sidebar', 'spiphoto-fse' ); ?>">

	<!-- wp:group {"className":"sidebar-widget","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"},"blockGap":"0"}}} -->
	<div class="wp-block-group sidebar-widget" style="border-radius:8px;padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
		<!-- wp:heading {"level":3,"className":"widget-title"} -->
		<h3 class="wp-block-heading widget-title"><?php esc_html_e( 'Don\'t miss', 'spiphoto-fse' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:query {"queryId":10,"query":{"perPage":5,"postType":"post","order":"desc","orderBy":"date","sticky":"only","inherit":false}} -->
		<div class="wp-block-query">
			<!-- wp:post-template {"layout":{"type":"default"}} -->
				<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"0.875rem"}}} -->
				<div class="wp-block-group post-list-item">
					<!-- wp:post-featured-image {"isLink":true,"width":"80px","height":"80px","style":{"border":{"radius":"6px"}}} /-->
					<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"0.3rem"}}} -->
					<div class="wp-block-group">
						<!-- wp:post-terms {"term":"category","className":"category-badge"} /-->
						<!-- wp:post-title {"level":4,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} /-->
						<!-- wp:post-date {"format":"j M Y","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.6875rem"},"color":{"text":"var(--sp-text-muted)"}}} /-->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->
			<!-- /wp:post-template -->
			<!-- wp:query-no-results -->
				<!-- wp:paragraph -->
				<p class="has-text-color"><?php esc_html_e( 'No pinned posts yet.', 'spiphoto-fse' ); ?></p>
				<!-- /wp:paragraph -->
			<!-- /wp:query-no-results -->
		</div>
		<!-- /wp:query -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"sidebar-widget","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"},"margin":{"top":"1.5rem"},"blockGap":"0"}}} -->
	<div class="wp-block-group sidebar-widget" style="border-radius:8px;margin-top:1.5rem;padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
		<!-- wp:heading {"level":3,"className":"widget-title"} -->
		<h3 class="wp-block-heading widget-title"><?php esc_html_e( 'Series', 'spiphoto-fse' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:categories {"taxonomy":"series","displayAsDropdown":true,"showPostCounts":true,"showLabel":false,"className":"sidebar-series"} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"sidebar-widget","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"},"margin":{"top":"1.5rem"},"blockGap":"0"}}} -->
	<div class="wp-block-group sidebar-widget" style="border-radius:8px;margin-top:1.5rem;padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
		<!-- wp:heading {"level":3,"className":"widget-title"} -->
		<h3 class="wp-block-heading widget-title"><?php esc_html_e( 'Places & regions', 'spiphoto-fse' ); ?></h3>
		<!-- /wp:heading -->
		<!-- wp:tag-cloud {"numberOfTags":30,"smallestFontSize":"0.6875rem","largestFontSize":"1.25rem","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.75rem"}}} /-->
	</div>
	<!-- /wp:group -->
</aside>
<!-- /wp:group -->
