<?php
/**
 * Title: Footer
 * Slug: spiphoto-fse/part-footer
 * Inserter: no
 * Description: Content of the footer template part, in a pattern so that its text can be translated.
 *
 * @package SpiphotoFSE
 */

?>
<!-- wp:group {"tagName":"footer","className":"site-footer","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"constrained","wideSize":"1200px"}} -->
<footer class="wp-block-group site-footer">

	<!-- wp:columns {"isStackedOnMobile":true,"style":{"spacing":{"padding":{"top":"1.75rem","bottom":"1.75rem","left":"clamp(1rem,4vw,2rem)","right":"clamp(1rem,4vw,2rem)"},"blockGap":{"left":"3rem"}},"border":{"bottom":{"color":"var(--sp-border)","width":"1px","style":"solid"}}}} -->
	<div class="wp-block-columns" style="border-bottom-color:var(--sp-border);border-bottom-style:solid;border-bottom-width:1px;padding-top:1.75rem;padding-right:clamp(1rem,4vw,2rem);padding-bottom:1.75rem;padding-left:clamp(1rem,4vw,2rem)">

		<!-- wp:column {"width":"60%"} -->
		<div class="wp-block-column" style="flex-basis:60%">
			<!-- wp:site-title {"level":0,"isLink":true,"style":{"spacing":{"margin":{"bottom":"0.35rem"}}}} /-->
			<!-- wp:site-tagline {"style":{"spacing":{"margin":{"bottom":"0.75rem"}}}} /-->
			<!-- wp:paragraph {"className":"footer-tagline-text","metadata":{"bindings":{"content":{"source":"spiphoto-fse/site","args":{"key":"footer_about"}}}}} -->
			<p class="footer-tagline-text"><?php esc_html_e( 'Site introduction (Settings → General)', 'spiphoto-fse' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"40%","className":"footer-partners"} -->
		<div class="wp-block-column footer-partners" style="flex-basis:40%">
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0.875rem"}}},"className":"footer-partners-label"} -->
			<p class="footer-partners-label" style="margin-bottom:0.875rem"><?php esc_html_e( 'Partners', 'spiphoto-fse' ); ?></p>
			<!-- /wp:paragraph -->
			<!-- wp:shortcode -->
[planche_contact categorie="partenaire"]
			<!-- /wp:shortcode -->
			<!-- wp:shortcode -->
[planche_contact categorie="partenaire" affichage="diaporama"]
			<!-- /wp:shortcode -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.35rem","padding":{"top":"0.875rem","bottom":"0.875rem","left":"clamp(1rem,4vw,2rem)","right":"clamp(1rem,4vw,2rem)"}}}} -->
	<div class="wp-block-group" style="padding-top:0.875rem;padding-right:clamp(1rem,4vw,2rem);padding-bottom:0.875rem;padding-left:clamp(1rem,4vw,2rem)">
		<!-- wp:paragraph {"className":"footer-copyright","metadata":{"bindings":{"content":{"source":"spiphoto-fse/site","args":{"key":"copyright"}}}}} -->
		<p class="footer-copyright"><?php esc_html_e( '© Site name · Powered by WordPress', 'spiphoto-fse' ); ?></p>
		<!-- /wp:paragraph -->
		<!-- wp:paragraph {"className":"footer-license","metadata":{"bindings":{"content":{"source":"spiphoto-fse/site","args":{"key":"photo_license"}}}}} -->
		<p class="footer-license"><?php esc_html_e( 'Photo license (Settings → General)', 'spiphoto-fse' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</footer>
<!-- /wp:group -->
