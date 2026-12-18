<?php
/**
 * Title: Call to action over image
 * Slug: light/home-urgent
 * Categories: light
 * Description: Dark full-bleed image with a short prompt and two actions.
 * Viewport Width: 1440
 *
 * @package Light
 */

?>
<!-- wp:group {"className":"light-v1 light-urgent light-section light-section--editorial","layout":{"type":"default"},"tagName":"section","align":"full","lock":{"move":true,"remove":true},"templateLock":"contentOnly"} -->
<section class="wp-block-group alignfull light-v1 light-urgent light-section light-section--editorial">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"light-v1__image light-urgent__photo","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full light-v1__image light-urgent__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-story.svg' ) ); ?>" alt="" /></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"light-container light-grid","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-container light-grid">
<!-- wp:group {"className":"light-urgent__copy","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-urgent__copy">
<!-- wp:paragraph {"className":"light-v1__eyebrow","lock":{"move":true,"remove":true}} -->
<p class="light-v1__eyebrow"><?php esc_html_e( 'Lorem ipsum dolor', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"light-v1__heading","lock":{"move":true,"remove":true},"levelOptions":[2]} -->
<h2 class="wp-block-heading light-v1__heading"><?php esc_html_e( 'Lorem ipsum dolor sit?', 'light' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"light-v1__body","lock":{"move":true,"remove":true}} -->
<p class="light-v1__body"><?php esc_html_e( 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore.', 'light' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-urgent__actions","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-urgent__actions">
<!-- wp:group {"className":"light-v1__actions","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-v1__actions">
<!-- wp:buttons {"lock":{"move":true,"remove":true}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"light-v1__primary","lock":{"move":true,"remove":true}} -->
<div class="wp-block-button light-v1__primary"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- wp:paragraph {"className":"light-v1__text-link","lock":{"move":true,"remove":true}} -->
<p class="light-v1__text-link"><a href="#"><?php esc_html_e( 'Dolor sit amet', 'light' ); ?> <span aria-hidden="true">→</span></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
