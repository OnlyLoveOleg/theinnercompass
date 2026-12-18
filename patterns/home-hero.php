<?php
/**
 * Title: Hero
 * Slug: light/home-hero
 * Categories: light
 * Description: Full-bleed image with heading, introduction, two actions and a short highlights list.
 * Viewport Width: 1440
 *
 * @package Light
 */

?>
<!-- wp:group {"className":"light-hero","layout":{"type":"default"},"tagName":"section","align":"full","lock":{"move":true,"remove":true},"templateLock":"contentOnly"} -->
<section class="wp-block-group alignfull light-hero">
<!-- wp:group {"className":"light-hero__canvas","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-hero__canvas">
<!-- wp:group {"className":"light-hero__content","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-hero__content">
<!-- wp:group {"className":"light-hero__copy","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-hero__copy">
<!-- wp:paragraph {"className":"light-hero__eyebrow","lock":{"move":true,"remove":true}} -->
<p class="light-hero__eyebrow"><?php esc_html_e( 'Lorem ipsum dolor', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"className":"light-hero__title","lock":{"move":true,"remove":true},"levelOptions":[1]} -->
<h1 class="wp-block-heading light-hero__title"><?php esc_html_e( 'Lorem ipsum dolor sit amet', 'light' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'consectetur', 'light' ); ?></mark></h1>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"light-hero__intro","lock":{"move":true,"remove":true}} -->
<p class="light-hero__intro"><?php esc_html_e( 'Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation.', 'light' ); ?></p>
<!-- /wp:paragraph -->
<!-- wp:group {"className":"light-hero__conversion","layout":{"type":"default"},"lock":{"move":true,"remove":true}} -->
<div class="wp-block-group light-hero__conversion">
<!-- wp:buttons {"lock":{"move":true,"remove":true}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"light-hero__primary","lock":{"move":true,"remove":true}} -->
<div class="wp-block-button light-hero__primary"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Lorem ipsum', 'light' ); ?></a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"light-hero__secondary","lock":{"move":true,"remove":true}} -->
<div class="wp-block-button light-hero__secondary"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Dolor sit amet', 'light' ); ?> <span aria-hidden="true">→</span></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:list {"className":"light-hero__trust","lock":{"move":true,"remove":true}} -->
<ul class="wp-block-list light-hero__trust"><!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Lorem ipsum dolor', 'light' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Sit amet consectetur', 'light' ); ?></li>
<!-- /wp:list-item -->
<!-- wp:list-item {"lock":{"move":true,"remove":true}} -->
<li><?php esc_html_e( 'Adipiscing elit sed', 'light' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"light-hero__photo","lock":{"move":true,"remove":true}} -->
<figure class="wp-block-image size-full light-hero__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder-hero.svg' ) ); ?>" alt="<?php esc_attr_e( 'Placeholder image.', 'light' ); ?>" /></figure>
<!-- /wp:image -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
