<?php
/**
 * Title: Single post
 * Slug: spiphoto-fse/template-single
 * Inserter: no
 * Description: Content of the single template, in a pattern so that its text can be translated.
 *
 * @package SpiphotoFSE
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained","wideSize":"1200px"},"htmlAttributes":{"id":"main-content"}} -->
<main id="main-content" class="wp-block-group">

	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.4rem","margin":{"bottom":"1.5rem"},"padding":{"top":"0.5rem","bottom":"0.5rem"}},"border":{"bottom":{"color":"var(--sp-border)","width":"1px","style":"solid"}}}} -->
	<div class="wp-block-group alignwide" style="border-bottom-color:var(--sp-border);border-bottom-style:solid;border-bottom-width:1px;margin-bottom:1.5rem;padding-top:0.5rem;padding-bottom:0.5rem">
		<!-- wp:home-link {"label":"<?php echo \SpiphotoFSE\json_attr( __( 'Home', 'spiphoto-fse' ) ); ?>","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.75rem"},"color":{"text":"var(--sp-text-muted)"}}} /-->
		<!-- wp:paragraph -->
		<p class="has-text-color">›</p>
		<!-- /wp:paragraph -->
		<!-- wp:post-terms {"term":"category","className":"category-badge"} /-->
		<!-- wp:paragraph -->
		<p class="has-text-color">›</p>
		<!-- /wp:paragraph -->
		<!-- wp:post-title {"level":0,"isLink":false,"style":{"color":{"text":"var(--sp-text-sec)"}}} /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:columns {"align":"wide","className":"sp-article-colonnes","style":{"spacing":{"blockGap":{"left":"3rem"}}}} -->
	<div class="wp-block-columns alignwide sp-article-colonnes">

		<!-- wp:column {"width":"30%","className":"sp-article-texte"} -->
		<div class="wp-block-column sp-article-texte" style="flex-basis:30%">
			<!-- wp:group {"tagName":"article","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"0"}}} -->
			<article class="wp-block-group">

				<!-- wp:group {"className":"sp-article-header","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"1rem"}}} -->
				<div class="wp-block-group sp-article-header">
					<!-- wp:post-terms {"term":"category","className":"category-badge"} /-->
					<!-- wp:post-title {"level":1,"style":{"spacing":{"margin":{"top":"0.5rem","bottom":"0"}}}} /-->

					<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"1.25rem","padding":{"top":"1rem","bottom":"1rem","left":"1.25rem","right":"1.25rem"},"margin":{"top":"1.25rem"}},"border":{"radius":"8px","left":{"color":"var(--sp-primary)","width":"4px","style":"solid"}}},"backgroundColor":"surface-raised"} -->
					<div class="wp-block-group has-surface-raised-background-color has-background" style="border-radius:8px;border-left-color:var(--sp-primary);border-left-style:solid;border-left-width:4px;margin-top:1.25rem;padding-top:1rem;padding-right:1.25rem;padding-bottom:1rem;padding-left:1.25rem">
						<!-- wp:post-author {"showAvatar":true,"avatarSize":40,"showBio":false,"byline":"<?php echo \SpiphotoFSE\json_attr( __( 'By', 'spiphoto-fse' ) ); ?>","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.875rem","fontWeight":"600"}}} /-->
						<!-- wp:separator {"className":"is-style-dots"} -->
						<hr class="wp-block-separator is-style-dots" />
						<!-- /wp:separator -->
						<!-- wp:post-date {"format":"j F Y","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.8125rem"},"color":{"text":"var(--sp-text-muted)"}}} /-->
					</div>
					<!-- /wp:group -->
				</div>
				<!-- /wp:group -->

				<!-- wp:post-content {"layout":{"type":"constrained","contentSize":"68ch"},"className":"entry-content sp-galerie-a-part","fontSize":"xl"} /-->

				<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.5rem","margin":{"top":"2rem","bottom":"0"},"padding":{"top":"1.5rem"}},"border":{"top":{"color":"var(--sp-border)","width":"1px","style":"solid"}}}} -->
				<div class="wp-block-group" style="border-top-color:var(--sp-border);border-top-style:solid;border-top-width:1px;margin-top:2rem;margin-bottom:0;padding-top:1.5rem">
					<!-- wp:paragraph -->
					<p class="has-text-color"><?php esc_html_e( 'Tags:', 'spiphoto-fse' ); ?></p>
					<!-- /wp:paragraph -->
					<!-- wp:post-terms {"term":"post_tag"} /-->
				</div>
				<!-- /wp:group -->

			</article>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"70%","className":"sp-article-galerie-col"} -->
		<div class="wp-block-column sp-article-galerie-col" style="flex-basis:70%">
			<!-- wp:group {"className":"sp-article-galerie"} -->
			<div class="wp-block-group sp-article-galerie"><!-- wp:paragraph {"className":"sp-article-galerie__placeholder"} -->
			<p class="sp-article-galerie__placeholder"><?php esc_html_e( 'The galleries of the post appear here, beside its text.', 'spiphoto-fse' ); ?></p>
			<!-- /wp:paragraph --></div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"sp-article-suite","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"0"}}} -->
	<div class="wp-block-group alignwide sp-article-suite">

		<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"},"style":{"spacing":{"margin":{"top":"2.5rem"},"padding":{"top":"1.5rem"}},"border":{"top":{"color":"var(--sp-border)","width":"1px","style":"solid"}}}} -->
		<div class="wp-block-group" style="border-top-color:var(--sp-border);border-top-style:solid;border-top-width:1px;margin-top:2.5rem;padding-top:1.5rem">
			<!-- wp:post-navigation-link {"type":"previous","label":"<?php echo \SpiphotoFSE\json_attr( __( '← Previous', 'spiphoto-fse' ) ); ?>","showTitle":true,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.875rem","fontWeight":"500"},"color":{"text":"var(--sp-text-sec)"}}} /-->
			<!-- wp:post-navigation-link {"type":"next","label":"<?php echo \SpiphotoFSE\json_attr( __( 'Next →', 'spiphoto-fse' ) ); ?>","showTitle":true,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.875rem","fontWeight":"500"},"color":{"text":"var(--sp-text-sec)"}}} /-->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"margin":{"top":"3rem"},"padding":{"top":"2rem"}},"border":{"top":{"color":"var(--sp-border)","width":"1px","style":"solid"}}}} -->
		<div class="wp-block-group" style="border-top-color:var(--sp-border);border-top-style:solid;border-top-width:1px;margin-top:3rem;padding-top:2rem">
			<!-- wp:heading {"level":2,"fontSize":"md"} -->
			<h2 class="wp-block-heading has-text-color has-md-font-size"><?php esc_html_e( 'Read also', 'spiphoto-fse' ); ?></h2>
			<!-- /wp:heading -->
			<!-- wp:query {"queryId":20,"query":{"perPage":6,"postType":"post","order":"desc","orderBy":"date","inherit":false}} -->
			<div class="wp-block-query">
				<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
					<!-- wp:group {"className":"post-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"blockGap":"0"}}} -->
					<div class="wp-block-group post-card" style="border-radius:8px">
						<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"8px 8px 0 0"}}} /-->
						<!-- wp:group {"className":"post-card-body","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"0.35rem"}}} -->
						<div class="wp-block-group post-card-body">
							<!-- wp:post-terms {"term":"category","className":"category-badge"} /-->
							<!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} /-->
							<!-- wp:post-date {"format":"j M Y","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.7rem"},"color":{"text":"var(--sp-text-muted)"}}} /-->
						</div>
						<!-- /wp:group -->
					</div>
					<!-- /wp:group -->
				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->
		</div>
		<!-- /wp:group -->

		<!-- wp:comments -->
		<div class="wp-block-comments">
			<!-- wp:comments-title {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"700","fontSize":"1.5rem"}}} /-->
			<!-- wp:comment-template -->
				<!-- wp:columns -->
				<div class="wp-block-columns">
					<!-- wp:column {"width":"44px"} -->
					<div class="wp-block-column" style="flex-basis:44px">
						<!-- wp:avatar {"size":40,"style":{"border":{"radius":"50%"}}} /-->
					</div>
					<!-- /wp:column -->
					<!-- wp:column -->
					<div class="wp-block-column">
						<!-- wp:comment-author-name {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontWeight":"600","fontSize":"0.875rem"}}} /-->
						<!-- wp:group {"layout":{"type":"flex"}} -->
						<div class="wp-block-group">
							<!-- wp:comment-date {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.75rem"},"color":{"text":"var(--sp-text-muted)"}}} /-->
							<!-- wp:comment-edit-link /-->
						</div>
						<!-- /wp:group -->
						<!-- wp:comment-content {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--source-serif)","fontSize":"0.9375rem","lineHeight":"1.65"}}} /-->
						<!-- wp:comment-reply-link {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.75rem","fontWeight":"600"},"color":{"text":"var(--sp-primary)"}}} /-->
					</div>
					<!-- /wp:column -->
				</div>
				<!-- /wp:columns -->
			<!-- /wp:comment-template -->
			<!-- wp:comments-pagination -->
				<!-- wp:comments-pagination-previous /-->
				<!-- wp:comments-pagination-numbers /-->
				<!-- wp:comments-pagination-next /-->
			<!-- /wp:comments-pagination -->
			<!-- wp:post-comments-form /-->
		</div>
		<!-- /wp:comments -->

		<!-- wp:columns {"className":"sp-article-encadres","style":{"spacing":{"margin":{"top":"3rem"},"blockGap":{"left":"1.5rem"}}}} -->
		<div class="wp-block-columns sp-article-encadres" style="margin-top:3rem">

			<!-- wp:column {"width":"50%"} -->
			<div class="wp-block-column" style="flex-basis:50%">
				<!-- wp:group {"className":"sidebar-widget","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"},"blockGap":"0"}}} -->
				<div class="wp-block-group sidebar-widget" style="border-radius:8px;padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
					<!-- wp:heading {"level":3,"className":"widget-title"} -->
					<h3 class="wp-block-heading widget-title"><?php esc_html_e( 'Don\'t miss', 'spiphoto-fse' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:query {"queryId":21,"query":{"perPage":5,"postType":"post","order":"desc","orderBy":"date","sticky":"only","inherit":false}} -->
					<div class="wp-block-query">
						<!-- wp:post-template {"layout":{"type":"default"}} -->
							<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"},"style":{"spacing":{"blockGap":"0.875rem"}}} -->
							<div class="wp-block-group post-list-item">
								<!-- wp:post-featured-image {"isLink":true,"width":"72px","height":"72px","style":{"border":{"radius":"6px"}}} /-->
								<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"0.25rem"}}} -->
								<div class="wp-block-group">
									<!-- wp:post-title {"level":4,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} /-->
									<!-- wp:post-date {"format":"j M Y","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.6875rem"},"color":{"text":"var(--sp-text-muted)"}}} /-->
								</div>
								<!-- /wp:group -->
							</div>
							<!-- /wp:group -->
						<!-- /wp:post-template -->
					</div>
					<!-- /wp:query -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->

			<!-- wp:column {"width":"50%","className":"sp-encadres-pile"} -->
			<div class="wp-block-column sp-encadres-pile" style="flex-basis:50%">
				<!-- wp:group {"className":"sidebar-widget","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"},"blockGap":"0"}}} -->
				<div class="wp-block-group sidebar-widget" style="border-radius:8px;padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
					<!-- wp:heading {"level":3,"className":"widget-title"} -->
					<h3 class="wp-block-heading widget-title"><?php esc_html_e( 'Series', 'spiphoto-fse' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:categories {"taxonomy":"series","displayAsDropdown":true,"showPostCounts":true,"showLabel":false,"className":"sidebar-series"} /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:group {"className":"sidebar-widget","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"padding":{"top":"1.5rem","bottom":"1.5rem","left":"1.5rem","right":"1.5rem"},"blockGap":"0"}}} -->
				<div class="wp-block-group sidebar-widget" style="border-radius:8px;padding-top:1.5rem;padding-right:1.5rem;padding-bottom:1.5rem;padding-left:1.5rem">
					<!-- wp:heading {"level":3,"className":"widget-title"} -->
					<h3 class="wp-block-heading widget-title"><?php esc_html_e( 'Places', 'spiphoto-fse' ); ?></h3>
					<!-- /wp:heading -->
					<!-- wp:tag-cloud {"numberOfTags":25,"smallestFontSize":"0.6875rem","largestFontSize":"1.25rem","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.75rem"}}} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->

		</div>
		<!-- /wp:columns -->

	</div>
	<!-- /wp:group -->

</main>
<!-- /wp:group -->
