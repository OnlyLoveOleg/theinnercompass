<?php
/**
 * Title: Image and list
 * Slug: light/home-area
 * Categories: light
 * Description: Introduction with a two-column list beside an illustration.
 * Viewport Width: 1440
 *
 * @package Light
 */

?>
<!-- wp:group {"className":"light-v1 light-area light-section","layout":{"type":"default"},"tagName":"section","align":"full","lock":{"move":true,"remove":true},"templateLock":"contentOnly"} -->
<section class="wp-block-group alignfull light-v1 light-area light-section">
<!-- wp:group {"className":"light-container light-grid","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-container light-grid">
<!-- wp:group {"className":"light-area__copy","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-area__copy">
<!-- wp:paragraph {"className":"light-v1__eyebrow","lock":{"move":true,"remove":true}} -->
<p class="light-v1__eyebrow"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"light-v1__heading","lock":{"move":true,"remove":true},"levelOptions":[2]} -->
<h2 class="wp-block-heading light-v1__heading"><?php esc_html_e( 'Lorem ipsum dolor sit amet.', 'light' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"light-v1__body","lock":{"move":true,"remove":true}} -->
<p class="light-v1__body"><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:list {"className":"light-area__locations","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list light-area__locations"><!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Lorem', 'light' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Ipsum', 'light' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Dolor', 'light' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Sit amet', 'light' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Consectetur', 'light' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Adipiscing', 'light' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
<!-- wp:paragraph {"className":"light-area__note","lock":{"move":true,"remove":true}} -->
<p class="light-area__note"><?php esc_html_e( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"light-v1__text-link","lock":{"move":true,"remove":true}} -->
<p class="light-v1__text-link"><a href="#"><?php esc_html_e( 'Lorem ipsum dolor', 'light' ); ?> <span aria-hidden="true">→</span></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-area__visual","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-area__visual">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"light-area__graphic","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full light-area__graphic"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-media.svg' ) ); ?>" alt="<?php esc_attr_e( 'Placeholder image.', 'light' ); ?>" /></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
