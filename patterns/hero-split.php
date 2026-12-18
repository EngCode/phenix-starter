<?php
/**
 * Title: Hero: Text and Image
 * Slug: phenix-starter/hero-split
 * Categories: banner, phenix-starter-sections
 * Keywords: hero, banner, intro, header
 * Description: A two-column hero with a heading, text, two buttons and an image.
 * Viewport Width: 1400
 *
 * @package Phenix_Starter
 * @since Phenix Starter 1.0.0
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"},"gradient":"primary-soft"} -->
<div class="wp-block-group alignfull has-primary-soft-gradient-background has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|50"}}},"verticalAlignment":"center"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"phenix-starter-badge","style":{"typography":{"fontWeight":"800"},"spacing":{"padding":{"top":"0.35rem","bottom":"0.35rem","left":"0.85rem","right":"0.85rem"}},"border":{"radius":"999px"}},"backgroundColor":"primary-offwhite","textColor":"primary-hvr","fontSize":"small"} -->
<p class="phenix-starter-badge has-primary-hvr-color has-primary-offwhite-background-color has-text-color has-background has-small-font-size" style="border-radius:999px;padding-top:0.35rem;padding-right:0.85rem;padding-bottom:0.35rem;padding-left:0.85rem;font-weight:800"><?php esc_html_e( 'New: Phenix Starter', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"fontSize":"xxx-large"} -->
<h1 class="wp-block-heading has-xxx-large-font-size"><?php esc_html_e( 'Build a site your visitors remember', 'phenix-starter' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"gray","fontSize":"large"} -->
<p class="has-gray-color has-text-color has-large-font-size"><?php esc_html_e( 'Ready-made pages and sections, clean typography and colours you set once. Launch a business site in an afternoon and keep improving it from the editor.', 'phenix-starter' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get Started', 'phenix-starter' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Our Services', 'phenix-starter' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"0.75rem"}}} -->
<figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.svg' ) ); ?>" alt="<?php esc_attr_e( 'Illustration of a website layout with cards and a call to action', 'phenix-starter' ); ?>" style="border-radius:0.75rem"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
