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
  <!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"6rem","fontWeight":"900","letterSpacing":"-0.04em","lineHeight":"1"},"color":{"text":"#936893"},"spacing":{"margin":{"bottom":"0"}}}} -->
  <p class="has-text-color" style="color:#936893;font-family:var(--wp--preset--font-family--dm-sans);font-size:6rem;font-weight:900;line-height:1;letter-spacing:-0.04em;margin-bottom:0">404</p>
  <!-- /wp:paragraph -->
  <!-- wp:heading {"level":1,"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"800","fontSize":"clamp(1.75rem,4vw,2.5rem)"},"color":{"text":"#f2efe8"},"spacing":{"margin":{"top":"0.5rem"}}}} -->
  <h1 class="wp-block-heading has-text-color" style="color:#f2efe8;margin-top:0.5rem;font-family:var(--wp--preset--font-family--playfair);font-size:clamp(1.75rem,4vw,2.5rem);font-weight:800"><?php esc_html_e( 'Page not found', 'spiphoto-fse' ); ?></h1>
  <!-- /wp:heading -->
  <!-- wp:paragraph {"style":{"typography":{"fontFamily":"var(--wp--preset--font-family--source-serif)","fontSize":"1.0625rem","lineHeight":"1.7"},"color":{"text":"#9e9a8e"}}} -->
  <p class="has-text-color" style="color:#9e9a8e;font-family:var(--wp--preset--font-family--source-serif);font-size:1.0625rem;line-height:1.7"><?php esc_html_e( 'The page you are looking for does not exist or has been moved. Go back to the home page or try a search.', 'spiphoto-fse' ); ?></p>
  <!-- /wp:paragraph -->
  <!-- wp:search {"label":"<?php echo \SpiphotoFSE\json_attr( __( 'Search', 'spiphoto-fse' ) ); ?>","showLabel":false,"placeholder":"<?php echo \SpiphotoFSE\json_attr( __( 'Search the site…', 'spiphoto-fse' ) ); ?>","buttonText":"<?php echo \SpiphotoFSE\json_attr( _x( 'Search', 'button', 'spiphoto-fse' ) ); ?>","buttonPositionType":"button-outside","style":{"spacing":{"margin":{"top":"2rem"}}}} /-->
  <!-- wp:buttons {"style":{"spacing":{"margin":{"top":"1.5rem"}}}} -->
  <div class="wp-block-buttons" style="margin-top:1.5rem">
    <!-- wp:button {"style":{"border":{"radius":"2px"},"color":{"background":"#f2efe8","text":"#161a0e"}}} -->
    <div class="wp-block-button"><a class="wp-block-button__link has-text-color has-background wp-element-button" href="/" style="border-radius:2px;background-color:#f2efe8;color:#161a0e"><?php esc_html_e( '← Back to home', 'spiphoto-fse' ); ?></a></div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->
</main>
<!-- /wp:group -->
