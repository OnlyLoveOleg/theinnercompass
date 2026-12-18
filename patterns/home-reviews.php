<?php
/**
 * Title: Testimonials
 * Slug: light/home-reviews
 * Categories: light
 * Description: Introduction beside editable quotes.
 * Viewport Width: 1440
 *
 * @package Light
 */

?>
<!-- wp:group {"className":"light-v1 light-reviews light-section light-section--compact","layout":{"type":"default"},"tagName":"section","align":"full","lock":{"move":true,"remove":true},"templateLock":"contentOnly"} -->
<section class="wp-block-group alignfull light-v1 light-reviews light-section light-section--compact">
<!-- wp:group {"className":"light-container light-grid","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-container light-grid">
<!-- wp:group {"className":"light-v1__intro","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-v1__intro">
<!-- wp:paragraph {"className":"light-v1__eyebrow","lock":{"move":true,"remove":true}} -->
<p class="light-v1__eyebrow"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"light-v1__heading","lock":{"move":true,"remove":true},"levelOptions":[2]} -->
<h2 class="wp-block-heading light-v1__heading"><?php esc_html_e( 'Lorem ipsum dolor.', 'light' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"light-v1__body","lock":{"move":true,"remove":true}} -->
<p class="light-v1__body"><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'light' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-reviews__quotes","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-reviews__quotes">
<!-- wp:quote {"className":"light-reviews__quote","lock":{"move":true,"remove":true}} -->
<blockquote class="wp-block-quote light-reviews__quote"><!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p><?php esc_html_e( 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.', 'light' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Lorem Ipsum', 'light' ); ?></cite></blockquote>
<!-- /wp:quote -->
<!-- wp:quote {"className":"light-reviews__quote","lock":{"move":true,"remove":true}} -->
<blockquote class="wp-block-quote light-reviews__quote"><!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p><?php esc_html_e( 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.', 'light' ); ?></p>
<!-- /wp:paragraph --><cite><?php esc_html_e( 'Dolor Sit', 'light' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
