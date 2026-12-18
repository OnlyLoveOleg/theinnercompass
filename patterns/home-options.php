<?php
/**
 * Title: Options
 * Slug: light/home-options
 * Categories: light
 * Description: Image with caption beside a counted list of options.
 * Viewport Width: 1440
 *
 * @package Light
 */

?>
<!-- wp:group {"className":"light-v1 light-options light-section","layout":{"type":"default"},"tagName":"section","align":"full","lock":{"move":true,"remove":true},"templateLock":"contentOnly"} -->
<section class="wp-block-group alignfull light-v1 light-options light-section">
<!-- wp:group {"className":"light-container light-grid","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-container light-grid">
<!-- wp:group {"className":"light-v1__intro","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-v1__intro">
<!-- wp:paragraph {"className":"light-v1__eyebrow","lock":{"move":true,"remove":true}} -->
<p class="light-v1__eyebrow"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"className":"light-v1__heading","lock":{"move":true,"remove":true},"levelOptions":[2]} -->
<h2 class="wp-block-heading light-v1__heading"><?php esc_html_e( 'Lorem ipsum dolor sit amet.', 'light' ); ?></h2>
<!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-options__photography","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-options__photography">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"light-v1__image light-options__image","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full light-v1__image light-options__image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-media.svg' ) ); ?>" alt="<?php esc_attr_e( 'Placeholder image.', 'light' ); ?>" /></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"light-options__caption","lock":{"move":true,"remove":true}} -->
<p class="light-options__caption"><?php esc_html_e( 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.', 'light' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-options__list","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-options__list">
<!-- wp:group {"className":"light-options__item","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-options__item">
<!-- wp:heading {"level":3,"lock":{"move":true,"remove":true},"levelOptions":[3]} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'light' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-options__item","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-options__item">
<!-- wp:heading {"level":3,"lock":{"move":true,"remove":true},"levelOptions":[3]} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Dolor sit amet', 'light' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'light' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-options__item","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-options__item">
<!-- wp:heading {"level":3,"lock":{"move":true,"remove":true},"levelOptions":[3]} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Consectetur', 'light' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'light' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"light-options__item","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-options__item">
<!-- wp:heading {"level":3,"lock":{"move":true,"remove":true},"levelOptions":[3]} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Adipiscing elit', 'light' ); ?></h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"lock":{"move":true,"remove":true}} -->
<p><?php esc_html_e( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'light' ); ?></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
