<?php
/**
 * Title: Header
 * Slug: light/header
 * Categories: light
 * Description: Site logo, site title and primary navigation with a call-to-action link.
 * Viewport Width: 1440
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package Light
 */

?>
<!-- wp:group {"align":"full","className":"light-header","backgroundColor":"white","textColor":"contrast","layout":{"type":"constrained"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group alignfull light-header has-contrast-color has-white-background-color has-text-color has-background">
<!-- wp:group {"align":"wide","className":"light-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group alignwide light-header__inner">
<!-- wp:group {"className":"light-header__brand","layout":{"type":"flex","flexWrap":"nowrap"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-header__brand">
<!-- wp:site-logo {"width":160,"shouldSyncIcon":false} /-->
<!-- wp:site-title {"level":0} /-->
</div>
<!-- /wp:group -->
<!-- wp:navigation {"ariaLabel":"<?php echo esc_attr__( 'Primary', 'light' ); ?>","className":"light-header__nav","overlayBackgroundColor":"primary","overlayTextColor":"white","overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"right","flexWrap":"nowrap"}} -->
<!-- wp:navigation-link {"label":<?php echo wp_json_encode( esc_html__( 'Lorem', 'light' ) ); ?>,"url":"#","kind":"custom"} /-->
<!-- wp:navigation-link {"label":<?php echo wp_json_encode( esc_html__( 'Ipsum', 'light' ) ); ?>,"url":"#","kind":"custom"} /-->
<!-- wp:navigation-link {"label":<?php echo wp_json_encode( esc_html__( 'Dolor', 'light' ) ); ?>,"url":"#","kind":"custom"} /-->
<!-- wp:navigation-link {"label":<?php echo wp_json_encode( esc_html__( 'Sit amet', 'light' ) ); ?>,"url":"#","kind":"custom"} /-->
<!-- wp:navigation-link {"label":<?php echo wp_json_encode( esc_html__( 'Get started', 'light' ) ); ?>,"url":"#","kind":"custom","className":"light-header__menu-cta"} /-->
<!-- /wp:navigation -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
