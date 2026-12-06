<?php
/**
 * Title: Page header
 * Slug: spiphoto-fse/page-header
 * Categories: spiphoto-fse-headers
 * Keywords: header, title, introduction, lead
 * Description: Eyebrow, main title and lead paragraph, to open a page (about us, outings, membership…).
 */
?>
<!-- wp:group {"className":"sp-page-header","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|7","bottom":"var:preset|spacing|6"},"margin":{"bottom":"var:preset|spacing|7"}}}} -->
<div class="wp-block-group sp-page-header" style="margin-bottom:var(--wp--preset--spacing--7);padding-top:var(--wp--preset--spacing--7);padding-bottom:var(--wp--preset--spacing--6)">
<!-- wp:paragraph {"className":"sp-eyebrow"} -->
<p class="sp-eyebrow"><?php esc_html_e( '[Eyebrow]', 'spiphoto-fse' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Page title', 'spiphoto-fse' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sp-lead"} -->
<p class="sp-lead"><?php esc_html_e( 'One or two sentences to introduce the page: what readers will find here and why it matters to them.', 'spiphoto-fse' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
