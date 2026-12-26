<?php
/**
 * Title: Header
 * Slug: spiphoto-fse/part-header
 * Inserter: no
 * Description: Content of the header template part, in a pattern so that its text can be translated.
 *
 * @package SpiphotoFSE
 */

?>
<!-- wp:group {"tagName":"header","className":"site-header","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<header class="wp-block-group site-header">

  <!-- wp:group {"className":"header-topbar","layout":{"type":"constrained","wideSize":"1200px"}} -->
  <div class="wp-block-group header-topbar">
    <!-- wp:group {"className":"header-topbar-inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"1rem"}}} -->
    <div class="wp-block-group header-topbar-inner">

      <!-- wp:navigation {"ref":<?php echo (int) \SpiphotoFSE\nav_menu_id( 'menu-principal' ); ?>,"overlayMenu":"never","className":"topbar-navigation","layout":{"type":"flex","justifyContent":"left","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0"}}} /-->

      <!-- wp:group {"className":"topbar-right","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
      <div class="wp-block-group topbar-right">
        <!-- wp:search {"label":"<?php echo \SpiphotoFSE\json_attr( __( 'Search', 'spiphoto-fse' ) ); ?>","showLabel":false,"placeholder":"<?php echo \SpiphotoFSE\json_attr( __( 'Search…', 'spiphoto-fse' ) ); ?>","buttonText":"<?php echo \SpiphotoFSE\json_attr( __( 'Search', 'spiphoto-fse' ) ); ?>","buttonUseIcon":true,"className":"topbar-search","style":{"border":{"radius":"4px"}}} /-->
      </div>
      <!-- /wp:group -->

    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"className":"header-brand-row","layout":{"type":"constrained","wideSize":"1200px"}} -->
  <div class="wp-block-group header-brand-row">
    <!-- wp:group {"className":"header-brand-inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
    <div class="wp-block-group header-brand-inner">
      <!-- wp:group {"className":"header-brand","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
      <div class="wp-block-group header-brand">
        <!-- wp:site-logo {"width":44,"shouldSyncIcon":false} /-->
        <!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"},"style":{"spacing":{"blockGap":"0.1rem"}}} -->
        <div class="wp-block-group">
          <!-- wp:site-title {"level":0,"isLink":true} /-->
          <!-- wp:site-tagline {} /-->
        </div>
        <!-- /wp:group -->
      </div>
      <!-- /wp:group -->
      <!-- wp:shortcode -->
[planche_contact categorie="adherent,bienfaiteur" affichage="pellicule"]
      <!-- /wp:shortcode -->
      <!-- wp:search {"label":"<?php echo \SpiphotoFSE\json_attr( __( 'Search', 'spiphoto-fse' ) ); ?>","showLabel":false,"placeholder":"<?php echo \SpiphotoFSE\json_attr( __( 'Search…', 'spiphoto-fse' ) ); ?>","buttonText":"<?php echo \SpiphotoFSE\json_attr( __( 'Search', 'spiphoto-fse' ) ); ?>","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"className":"sp-search-mobile"} /-->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->

  <!-- wp:group {"className":"header-cats-bar","layout":{"type":"constrained","wideSize":"1200px"}} -->
  <div class="wp-block-group header-cats-bar">
    <!-- wp:navigation {"ref":<?php echo (int) \SpiphotoFSE\nav_menu_id( 'categorie' ); ?>,"overlayMenu":"mobile","className":"cats-navigation","layout":{"type":"flex","justifyContent":"left","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0"}}} /-->
    <!-- wp:navigation {"ref":<?php echo (int) \SpiphotoFSE\nav_menu_id( 'menu-principal' ); ?>,"overlayMenu":"always","className":"topbar-navigation-mobile","layout":{"type":"flex","justifyContent":"left","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"0"}}} /-->
  </div>
  <!-- /wp:group -->

</header>
<!-- /wp:group -->
