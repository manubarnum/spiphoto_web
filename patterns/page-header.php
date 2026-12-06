<?php
/**
 * Title: En-tête de page
 * Slug: spiphoto-fse/page-header
 * Categories: spiphoto-fse-headers
 * Keywords: en-tête, titre, introduction, chapô
 * Description: Surtitre, titre principal et chapô, pour ouvrir une page (le club, les sorties, l'adhésion…).
 */
?>
<!-- wp:group {"className":"sp-page-header","layout":{"type":"constrained"},"style":{"spacing":{"padding":{"top":"var:preset|spacing|7","bottom":"var:preset|spacing|6"},"margin":{"bottom":"var:preset|spacing|7"}}}} -->
<div class="wp-block-group sp-page-header" style="margin-bottom:var(--wp--preset--spacing--7);padding-top:var(--wp--preset--spacing--7);padding-bottom:var(--wp--preset--spacing--6)">
<!-- wp:paragraph {"className":"sp-eyebrow"} -->
<p class="sp-eyebrow">[Surtitre]</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Titre de la page</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"sp-lead"} -->
<p class="sp-lead">Une ou deux phrases pour présenter le contenu de la page : ce que le lecteur va y trouver et pourquoi cela le concerne.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
