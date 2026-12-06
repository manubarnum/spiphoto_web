<?php
/**
 * Title: Practical information
 * Slug: spiphoto-fse/practical-info
 * Categories: spiphoto-fse-sections
 * Keywords: information, practical, place, hours, meeting, contact, address
 * Description: Section title and three cards: where to find us, when to meet us, how to contact us.
 */
?>
<!-- wp:group {"layout":{"type":"constrained"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|7","bottom":"var:preset|spacing|7"}}}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--7);margin-bottom:var(--wp--preset--spacing--7)">
<!-- wp:group {"className":"section-header","layout":{"type":"default"}} -->
<div class="wp-block-group section-header">
<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Practical information', 'spiphoto-fse' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|5"}}}} -->
<div class="wp-block-columns">
<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Where to find us', 'spiphoto-fse' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[Venue name]', 'spiphoto-fse' ); ?><br><?php esc_html_e( '[Address]', 'spiphoto-fse' ); ?><br><?php esc_html_e( '[Postcode and town]', 'spiphoto-fse' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'When to meet us', 'spiphoto-fse' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[Meeting day and time]', 'spiphoto-fse' ); ?><br><?php esc_html_e( 'Except during school holidays.', 'spiphoto-fse' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column">
<!-- wp:group {"className":"is-style-card","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-card">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Contact us', 'spiphoto-fse' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '[Email address]', 'spiphoto-fse' ); ?><br><?php esc_html_e( 'Or come and see us at a meeting: the first session is free.', 'spiphoto-fse' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
