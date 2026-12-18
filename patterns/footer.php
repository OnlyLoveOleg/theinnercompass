<?php
/**
 * Title: Footer
 * Slug: light/footer
 * Categories: light
 * Description: Site title, link columns and a bottom bar.
 * Viewport Width: 1440
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Light
 */

?>
<!-- wp:group {"className":"light-footer light-section light-section--compact","layout":{"type":"default"},"align":"full","lock":{"move":true,"remove":true}} -->
<div class="wp-block-group alignfull light-footer light-section light-section--compact">
<!-- wp:group {"className":"light-container","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-container">
<!-- wp:group {"className":"light-grid","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-grid">
<!-- wp:group {"className":"light-footer__brand","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-footer__brand">
<!-- wp:site-title {"level":0} /-->
<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'light' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-footer__column","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-footer__column">
<!-- wp:heading {"lock":{"move":true,"remove":true},"levelOptions":[2]} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"light-footer__links","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list light-footer__links"><!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Dolor sit', 'light' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Amet consectetur', 'light' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Adipiscing', 'light' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-footer__column","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-footer__column">
<!-- wp:heading {"lock":{"move":true,"remove":true},"levelOptions":[2]} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Dolor sit', 'light' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:list {"className":"light-footer__links","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list light-footer__links"><!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Lorem', 'light' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Ipsum', 'light' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Dolor', 'light' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-footer__column","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-footer__column">
<!-- wp:heading {"lock":{"move":true,"remove":true},"levelOptions":[2]} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Amet', 'light' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p><?php esc_html_e( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"light-v1__text-link","lock":{"move":true,"remove":true}} -->
<p class="light-v1__text-link"><a href="#"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?> <span aria-hidden="true">→</span></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-footer__bottom","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-footer__bottom">
<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"light-footer__links","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list light-footer__links"><!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></a></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><a href="#"><?php esc_html_e( 'Dolor sit', 'light' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
