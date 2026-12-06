<?php
/**
 * Title: Search results
 * Slug: spiphoto-fse/template-search
 * Inserter: no
 * Description: Content of the search template, in a pattern so that its text can be translated.
 *
 * @package SpiphotoFSE
 */

?>
<!-- wp:group {"tagName":"main","layout":{"type":"constrained","wideSize":"1200px"},"htmlAttributes":{"id":"main-content"}} -->
<main id="main-content" class="wp-block-group">
  <!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"className":"section-header"} -->
  <div class="wp-block-group section-header">
    <!-- wp:query-title {"type":"search","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"800","fontSize":"clamp(1.5rem,3vw,2rem)"},"color":{"text":"var(--sp-text)"}}} /-->
    <!-- wp:group {"className":"sp-search-ideas sp-search-ideas--results"} -->
    <div class="wp-block-group sp-search-ideas sp-search-ideas--results"><!-- wp:paragraph {"className":"sp-search-ideas__label"} -->
    <p class="sp-search-ideas__label"><?php esc_html_e( 'Other ideas:', 'spiphoto-fse' ); ?></p>
    <!-- /wp:paragraph --></div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
  <!-- wp:query {"queryId":0,"query":{"perPage":9,"postType":"post","order":"desc","orderBy":"relevance","inherit":true}} -->
  <div class="wp-block-query">
    <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
      <!-- wp:group {"className":"post-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"border":{"radius":"8px"},"spacing":{"blockGap":"0"}}} -->
      <div class="wp-block-group post-card" style="border-radius:8px">
        <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"8px 8px 0 0"}}} /-->
        <!-- wp:group {"className":"post-card-body","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"0.4rem"}}} -->
        <div class="wp-block-group post-card-body">
          <!-- wp:post-terms {"term":"category","className":"category-badge"} /-->
          <!-- wp:post-title {"level":3,"isLink":true,"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} /-->
          <!-- wp:post-date {"format":"j M Y","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--dm-sans)","fontSize":"0.75rem"},"color":{"text":"var(--sp-text-muted)"}}} /-->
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
      <p><?php esc_html_e( 'No results for your search.', 'spiphoto-fse' ); ?></p>
      <!-- /wp:paragraph -->
      <!-- wp:group {"className":"sp-search-ideas"} -->
      <div class="wp-block-group sp-search-ideas"><!-- wp:paragraph {"className":"sp-search-ideas__label"} -->
      <p class="sp-search-ideas__label"><?php esc_html_e( 'Try instead:', 'spiphoto-fse' ); ?></p>
      <!-- /wp:paragraph --></div>
      <!-- /wp:group -->
    <!-- /wp:query-no-results -->
  </div>
  <!-- /wp:query -->
</main>
<!-- /wp:group -->
