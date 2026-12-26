<?php
/**
 * Title: Page not found
 * Slug: spiphoto-fse/template-404
 * Inserter: no
 * Description: Content of the 404 template, in a pattern so that its text can be translated.
 *
 * @package SpiphotoFSE
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained","wideSize":"600px"},"htmlAttributes":{"id":"main-content"}} -->
<main id="main-content" class="wp-block-group">
  <!-- wp:paragraph {"className":"sp-404-code","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"6rem","fontWeight":"900","letterSpacing":"-0.04em","lineHeight":"1"},"spacing":{"margin":{"bottom":"0"}}}} -->
  <p class="sp-404-code" style="font-family:var(--wp--preset--font-family--dm-sans);font-size:6rem;font-weight:900;line-height:1;letter-spacing:-0.04em;margin-bottom:0">404</p>
  <!-- /wp:paragraph -->
  <!-- wp:heading {"level":1,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"800","fontSize":"clamp(1.75rem,4vw,2.5rem)"},"spacing":{"margin":{"top":"0.5rem"}}}} -->
  <h1 class="wp-block-heading" style="margin-top:0.5rem;font-family:var(--wp--preset--font-family--playfair);font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800"><?php esc_html_e( 'Page not found', 'spiphoto-fse' ); ?></h1>
  <!-- /wp:heading -->
  <!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--source-serif)","fontSize":"1.0625rem","lineHeight":"1.7"}},"textColor":"text-secondary"} -->
  <p class="has-text-secondary-color has-text-color" style="font-family:var(--wp--preset--font-family--source-serif);font-size:1.0625rem;line-height:1.7"><?php esc_html_e( 'The page you are looking for does not exist or has been moved. Go back to the home page or try a search.', 'spiphoto-fse' ); ?></p>
  <!-- /wp:paragraph -->
  <!-- wp:search {"label":"<?php echo \SpiphotoFSE\json_attr( __( 'Search', 'spiphoto-fse' ) ); ?>","showLabel":false,"placeholder":"<?php echo \SpiphotoFSE\json_attr( __( 'Search the site…', 'spiphoto-fse' ) ); ?>","buttonText":"<?php echo \SpiphotoFSE\json_attr( _x( 'Search', 'button', 'spiphoto-fse' ) ); ?>","buttonPositionType":"button-outside","style":{"spacing":{"margin":{"top":"2rem"}}}} /-->
  <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
  <div class="wp-block-buttons" style="margin-top:1.5rem">
    <!-- wp:button {"style":{"border":{"radius":"2px"}}} -->
    <div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/" style="border-radius:2px"><?php esc_html_e( '← Back to home', 'spiphoto-fse' ); ?></a></div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->
</main>
<!-- /wp:group -->
