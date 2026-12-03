<?php
/**
 * Title: Logos des partenaires
 * Slug: spiphoto-fse/footer-partners
 * Categories: footer
 * Inserter: no
 * Description: Intitulé « Partenaires » et logos des partenaires du club (extension Planche Contact).
 *
 * parts/footer.html n'appelle plus ce modèle depuis la 1.5.0, mais une copie
 * du pied de page enregistrée en base par l'éditeur de site (production)
 * peut encore l'appeler : il donne donc le même contenu que le fichier.
 */
?>
<!-- wp:paragraph {"style":{"spacing":{"margin":{"bottom":"0.875rem"}}},"className":"footer-partners-label"} -->
<p class="footer-partners-label" style="margin-bottom:0.875rem">Partenaires</p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[planche_contact categorie="partenaire"]
<!-- /wp:shortcode -->
