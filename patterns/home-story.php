<?php
/**
 * Title: Story
 * Slug: light/home-story
 * Categories: light
 * Description: Full-bleed image behind an editorial heading, body copy and a link.
 * Viewport Width: 1440
 *
 * @package Light
 */

?>
<!-- wp:group {"className":"light-story light-section light-section--editorial","layout":{"type":"default"},"tagName":"section","align":"full","lock":{"move":true,"remove":true},"templateLock":"contentOnly"} -->
<section class="wp-block-group alignfull light-story light-section light-section--editorial">
<!-- wp:group {"className":"light-container light-grid","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-container light-grid">
<!-- wp:group {"className":"light-story__photography","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-story__photography">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"light-story__photo","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full light-story__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-story.svg' ) ); ?>" alt="" /></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-story__content","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-story__content">
<!-- wp:paragraph {"className":"light-story__eyebrow","lock":{"move":true,"remove":true}} -->
<p class="light-story__eyebrow"><?php esc_html_e( 'Lorem ipsum dolor', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"light-story__heading","lock":{"move":true,"remove":true},"levelOptions":[2]} -->
<h2 class="wp-block-heading light-story__heading"><?php esc_html_e( 'Lorem ipsum dolor sit amet.', 'light' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"light-story__body","lock":{"move":true,"remove":true}} -->
<p class="light-story__body"><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"light-story__body","lock":{"move":true,"remove":true}} -->
<p class="light-story__body"><?php esc_html_e( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"light-story__action","lock":{"move":true,"remove":true}} -->
<p class="light-story__action"><a href="#"><span><?php esc_html_e( 'Lorem ipsum dolor', 'light' ); ?></span> <span aria-hidden="true">→</span></a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
